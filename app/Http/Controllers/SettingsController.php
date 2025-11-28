<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Settings;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    public function index()
    {
        // Clear cache after update
        \Artisan::call('cache:clear');
        \Artisan::call('view:clear');
        $settings = Settings::pluck('value', 'key');
        return view('backend.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        try {
            $validated = $request->validate([
                'app_name' => 'required|string|max:255',
                'app_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'footer_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'favicon' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp,ico|max:1024',
                'background-image' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp,ico|max:1024',
                'roof-cost' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp,ico|max:1024',
                'primary_color' => 'nullable|string|max:7',
                'secondary_color' => 'nullable|string|max:7',
                'contact_email' => 'nullable|email|max:255',
                'phone_number' => 'nullable|string|max:50',
                'address' => 'nullable|string|max:255',
                'footer_text' => 'nullable|string|max:500',
                'meta_description' => 'nullable|string|max:255',
                'facebook_url' => 'nullable|url',
                'twitter_url' => 'nullable|url',
                'instagram_url' => 'nullable|url',
                'linkedin_url' => 'nullable|url',
                'pinterest_url' => 'nullable|url',
                'youtube_url' => 'nullable|url',
                'tiktok_url' => 'nullable|url',
                'whatsapp_number' => 'nullable|string|max:20',
                // Schema settings
                'schema_local_business' => 'nullable|string',
                'schema_service' => 'nullable|string',
                'schema_local_business_enabled' => 'nullable|boolean',
                'schema_service_enabled' => 'nullable|boolean',
            ]);

            // Handle file uploads first
            $fileFields = ['app_logo', 'favicon', 'footer_logo', 'background-image', 'roof-cost'];
            
            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $old = Settings::where('key', $field)->first();
                    
                    // Delete old file if exists
                    if ($old && $old->value) {
                        $this->deleteImage($old->value);
                    }

                    // Handle new file upload
                    $file = $request->file($field);
                    $filePath = $this->handleImageUpload($file, $field);
                    
                    Settings::updateOrCreate(['key' => $field], ['value' => $filePath]);
                }
            }

            // Handle boolean fields (toggle switches)
            $booleanFields = [
                'schema_local_business_enabled',
                'schema_service_enabled',
            ];

            foreach ($booleanFields as $field) {
                $value = $request->has($field) ? 1 : 0;
                Settings::updateOrCreate(['key' => $field], ['value' => $value]);
            }

            // Handle regular text fields
            $regularFields = [
                'app_name',
                'primary_color',
                'secondary_color',
                'contact_email',
                'phone_number',
                'address',
                'footer_text',
                'meta_description',
                'facebook_url',
                'twitter_url',
                'instagram_url',
                'linkedin_url',
                'pinterest_url',
                'youtube_url',
                'tiktok_url',
                'whatsapp_number',
                'schema_local_business',
                'schema_service',
            ];

            foreach ($regularFields as $field) {
                if ($request->has($field)) {
                    Settings::updateOrCreate(
                        ['key' => $field],
                        ['value' => $request->input($field)]
                    );
                }
            }


            // Set default schema values if they don't exist
            $this->setDefaultSchemaValues();

            return back()->with('success', 'Settings updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            $errorMessage = collect($e->errors())->first()[0];
            return back()->with('error', $errorMessage);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Error updating settings: '.$e->getMessage());
        }
    }

    /**
     * Set default schema values if they don't exist
     */
    protected function setDefaultSchemaValues()
    {
        $defaultSchemas = [
            'schema_local_business' => $this->getDefaultLocalBusinessSchema(),
            'schema_service' => $this->getDefaultServiceSchema(),
            'schema_local_business_enabled' => 1,
            'schema_service_enabled' => 1,
        ];

        foreach ($defaultSchemas as $key => $defaultValue) {
            if (!Settings::where('key', $key)->exists()) {
                Settings::updateOrCreate(['key' => $key], ['value' => $defaultValue]);
            }
        }
    }

    /**
     * Get default Local Business Schema
     */
    protected function getDefaultLocalBusinessSchema()
    {
        return '{
    "@context": "https://schema.org",
    "@type": "DumpsterService",
    "name": "AID Dumpster",
    "description": "Professional Dumpster services",
    "url": "' . url('/') . '",
    "telephone": "' . setting('phone_number', '+1-XXX-XXX-XXXX') . '",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "' . (setting('address') ? explode(',', setting('address'))[0] : 'Your Street Address') . '",
        "addressLocality": "Your City",
        "addressRegion": "RI",
        "postalCode": "Your ZIP",
        "addressCountry": "US"
    },
    "areaServed": ["Rhode Island", "Massachusetts", "Connecticut"],
    "serviceArea": {
        "@type": "GeoCircle",
        "geoMidpoint": {
            "@type": "GeoCoordinates",
            "latitude": 41.5801,
            "longitude": -71.4774
        },
        "geoRadius": "50000"
    },
    "openingHours": "Mo-Fr 08:00-17:00",
    "sameAs": [
        "' . (setting('facebook_url') ?: '#') . '",
        "' . (setting('instagram_url') ?: '#') . '"
    ]
}';
    }

    /**
     * Get default Service Schema
     */
    protected function getDefaultServiceSchema()
    {
        return '{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Roofing Services",
    "provider": {
        "@type": "RoofingContractor",
        "name": "AID Roofing"
    },
    "areaServed": "Rhode Island, Massachusetts, Connecticut",
    "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Roofing Services",
        "itemListElement": [
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Residential Roofing"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Commercial Roofing"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Roof Repair"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Roof Replacement"
                }
            }
        ]
    }
}';
    }

    /**
     * Handle image upload and return relative path
     */
    protected function handleImageUpload($file, $type)
    {
        $baseName = 'settings_' . $type . '_' . Str::uuid();
        $originalExtension = $file->getClientOriginalExtension();
        $destinationPath = public_path('storage/settings');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $originalName = $baseName . '.' . $originalExtension;
        $file->move($destinationPath, $originalName);

        return 'settings/' . $originalName;
    }

    /**
     * Delete image from storage
     */
    protected function deleteImage($imagePath)
    {
        // Handle both full URLs and relative paths
        if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
            // Extract path from URL
            $parsedUrl = parse_url($imagePath);
            $imagePath = ltrim($parsedUrl['path'], '/');
            
            // Remove 'public/' if present in the path
            if (strpos($imagePath, 'public/') === 0) {
                $imagePath = substr($imagePath, 7);
            }
        }
        
        // Check if file exists and delete
        $fullPath = public_path('storage/' . $imagePath);
        if ($imagePath && file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}