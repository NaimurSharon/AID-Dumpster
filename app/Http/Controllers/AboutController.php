<?php

namespace App\Http\Controllers;

use App\Models\AboutPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AboutController extends Controller
{
    public function index()
    {
        $about = AboutPage::first();
        
        if (!$about) {
            $about = $this->createDefaultAboutPage();
        }
        
        return view('about.index', compact('about'));
    }
    
    public function show()
    {
        $about = AboutPage::first();
        
        if (!$about) {
            $about = $this->createDefaultAboutPage();
        }
        
        return view('frontend.partials.about-us', compact('about'));
    }
    
    public function edit()
    {
        $about = AboutPage::first();
        
        // Decode JSON fields if they are strings
        $jsonFields = ['who_we_are', 'our_vision', 'our_values', 'our_experience'];
        
        foreach ($jsonFields as $field) {
            if (is_string($about->$field)) {
                $about->$field = json_decode($about->$field, true);
            }
        }
        
        return view('backend.about.edit', compact('about'));
    }
    
    public function update(Request $request)
    {
        $about = AboutPage::firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'intro' => 'required|string',
            'content' => 'required|string',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'mission_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'who_we_are_title' => 'required|string',
            'who_we_are_content' => 'required|string',
            'our_vision' => 'required|array',
            'our_vision.*.title' => 'required|string',
            'our_vision.*.content' => 'required|string',
            'our_vision.*.image' => 'nullable|string',
            'our_values' => 'required|array',
            'our_values.*.title' => 'required|string',
            'our_values.*.content' => 'required|string',
            'our_experience' => 'required|array',
            'our_experience.*.title' => 'required|string',
            'our_experience.*.desc' => 'required|string',
            'our_experience.*.image' => 'nullable|string',
        ]);

        // Handle image uploads
        $imageFields = ['hero_image', 'mission_image'];
        
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                // Delete old image if exists
                if ($about->$field) {
                    $this->deleteImage($about->$field);
                }
                
                // Upload new image
                $about->$field = $this->handleImageUpload($request->file($field), $field);
            }
        }

        // Update text fields
        $about->title = $validated['title'];
        $about->intro = $validated['intro'];
        $about->content = $validated['content'];

        // Process who we are section
        $about->who_we_are = [
            'title' => $validated['who_we_are_title'],
            'content' => $validated['who_we_are_content']
        ];

        // Process our vision section
        $ourVision = [];
        foreach ($validated['our_vision'] as $item) {
            $ourVision[] = [
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => $this->handleImageUpload($item['image']) ?? null
            ];
        }
        $about->our_vision = $ourVision;

        // Process our values section
        $ourValues = [];
        foreach ($validated['our_values'] as $item) {
            $ourValues[] = [
                'title' => $item['title'],
                'content' => $item['content']
            ];
        }
        $about->our_values = $ourValues;

        // Process our experience section
        $ourExperience = [];
        foreach ($validated['our_experience'] as $item) {
            $ourExperience[] = [
                'title' => $item['title'],
                'desc' =>  $item['desc'],
                'image' => $this->handleImageUpload($item['image']) ?? null
            ];
        }
        $about->our_experience = $ourExperience;

        $about->save();

        return redirect()->route('admin.about.edit')->with('success', 'About page updated successfully');
    }

    /**
     * Handle image upload
     */
    protected function handleImageUpload($file, $type)
    {
        $baseName = 'about_' . $type . '_' . Str::uuid();
        $originalExtension = $file->getClientOriginalExtension();
        $destinationPath = public_path('storage/about');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $originalName = $baseName . '.' . $originalExtension;
        $file->move($destinationPath, $originalName);

        return 'about/' . $originalName;
    }

    /**
     * Delete image from storage
     */
    protected function deleteImage($imagePath)
    {
        if ($imagePath && file_exists(public_path('storage/' . $imagePath))) {
            unlink(public_path('storage/' . $imagePath));
        }
    }

    private function createDefaultAboutPage()
    {
        return AboutPage::create([
            'title' => 'About AID Roofing',
            'intro' => 'AID is beyond our name, it\'s our proud promise of unmatched roofing solutions woven into our brand\'s identity of helping homeowners across RI and MA, a commitment we\'ve proudly upheld since 1993.',
            'content' => '<p>Welcome to AID Roofing, where our journey is rooted in dedication to excellence, ensuring that every roofing project reflects our commitment to craftsmanship, reliability, and customer satisfaction. As your roofing company of choice, we follow the \'AID Way\'—driven by passion to exceed expectations and creating lasting, reliable roofs for our customers. As a locally-rooted company, we take pride in being a part of the communities we serve. From our skilled professionals, who are your neighbors, dedicated to upholding the structural integrity and aesthetic appeal of your home, AID Roofing believes a roof is more than just a shelter; it\'s a crucial investment in the longevity and security of your home.</p>',
            'hero_image' => 'about/hero.webp',
            'mission_image' => 'about/mission.webp',
            'who_we_are' => json_encode([
                'title' => 'Who We Are',
                'content' => '<p>At AID Roofing, we take pride in our dedicated team of roofing professionals. Our skilled and experienced roofers have been committed to delivering excellence in every project for the past 3 decades. From seasoned roofing experts to diligent project managers, our team works collaboratively to ensure the highest standards of craftsmanship, reliability, and customer satisfaction.</p>'
            ]),
            'our_vision' => json_encode([
                [
                    'title' => 'Our \'NORTH Star\'',
                    'content' => 'Our vision at AID is to set the standard in the roofing industry as the premier roofing specialist in the Northeast. We aspire to transform the roofing landscape through sustainable practices, technological innovation, and unparalleled customer service, making us the go-to choice for quality, efficiency, and reliability in roofing.',
                    'image' => 'uploads/default-bg.webp'
                ]
            ]),
            'our_values' => json_encode([
                [
                    'title' => 'Focused Excellence',
                    'content' => 'Committing to the highest standards in every aspect of work, ensuring quality and attention to detail.'
                ],
                [
                    'title' => 'Responsible Actions',
                    'content' => 'Embracing responsibility for decisions & actions, ensuring transparency & accountability at all levels.'
                ],
                [
                    'title' => 'Aligned Teamwork',
                    'content' => 'Promoting a collaborative environment where team members work together with respect and integrity.'
                ],
                [
                    'title' => 'Maximum Efficiency',
                    'content' => 'Streamlining processes and resources to achieve maximum productivity with minimal waste.'
                ],
                [
                    'title' => 'Ethical Leadership',
                    'content' => 'Leading by example in ethical conduct, ensuring fairness and honesty in all business dealings.'
                ]
            ]),
            'our_experience' => json_encode([
                [
                    'title' => '30 YEARS OF EXPERIENCED RooFERS',
                    'desc' => 'At AID Roofing, we take pride in our dedicated team of roofing professionals. Our skilled and experienced roofers have been committed to delivering excellence in every project for the past 3 decades. From seasoned roofing experts to diligent project managers, our team works collaboratively to ensure the highest standards of craftsmanship, reliability, and customer satisfaction.',
                    'image' => 'about/who-we-serve.webp'
                ]
            ])
        ]);
    }
}