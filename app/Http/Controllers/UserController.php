<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
use App\Models\ContractorProfile;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;



class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['profile', 'contractorProfile'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('backend.user.index', compact('users'));
    }
    
    public function ContractorIndex()
    {
        $user = Auth::user();
        
        $activeProjects = $user->projects()
            ->where('status', 'active')
            ->latest()
            ->take(3)
            ->get();
            
        $upcomingBookings = $user->bookings()
            ->where('status', 'confirmed')
            ->where('start_date', '>', now())
            ->orderBy('start_date')
            ->with(['service', 'contractor.contractorProfile'])
            ->take(3)
            ->get();
            
        return view('frontend.user.dashboard', [
            'activeProjects' => $activeProjects,
            'upcomingBookings' => $upcomingBookings
        ]);
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        $user = User::with(['profile', 'contractorProfile'])->findOrFail($id);
        return view('backend.user.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
     

    public function userEdit()
    {
        $user = User::with(['profile', 'contractorProfile'])->findOrFail(Auth::id());
        $profile = $user->profile;
        $contractorProfile = $user->contractorProfile;
        return view('frontend.user.profile.edit', compact('user', 'profile', 'contractorProfile'));
    }

    
    
    public function edit($id)
    {
        $user = User::with(['profile', 'contractorProfile'])->findOrFail($id);
        $profile = $user->profile;
        $contractorProfile = $user->contractorProfile;
        return view('backend.user.edit', compact('user','profile','contractorProfile'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, $id)
{
    $user = User::with(['profile', 'contractorProfile'])->findOrFail($id);
    $profile = $user->profile;
    
    // Common validation rules for all users
    $rules = [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255'],
        'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        
        // Profile validation
        'first_name' => ['required', 'string', 'max:50'],
        'last_name' => ['required', 'string', 'max:50'],
        'phone' => ['nullable', 'string', 'max:20'],
        'address' => ['nullable', 'string'],
        'city' => ['nullable', 'string', 'max:50'],
        'state' => ['nullable', 'string', 'max:50'],
        'zip_code' => ['nullable', 'string', 'max:20'],
        'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
    ];

    // Add contractor-specific validation if user is a contractor
    if ($profile->user_type === 'contractor') {
        $rules = array_merge($rules, [
            'company_name' => ['required', 'string', 'max:100'],
            'business_license' => ['nullable', 'string', 'max:100'],
            'years_experience' => ['nullable', 'integer'],
            'insurance_info' => ['nullable', 'string'],
            'specialties' => ['nullable', 'string'],
            'service_areas' => ['nullable', 'string'],
            'about' => ['nullable', 'string'],
            'website' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);
    }

    $validatedData = $request->validate($rules);

    // Update user data
    $userData = [
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
    ];

    if (!empty($validatedData['password'])) {
        $userData['password'] = Hash::make($validatedData['password']);
    }

    $user->update($userData);

    // Update profile data
    $profileData = [
        'first_name' => $validatedData['first_name'],
        'last_name' => $validatedData['last_name'],
        'phone' => $validatedData['phone'] ?? null,
        'address' => $validatedData['address'] ?? null,
        'city' => $validatedData['city'] ?? null,
        'state' => $validatedData['state'] ?? null,
        'zip_code' => $validatedData['zip_code'] ?? null,
    ];

    // Handle profile picture upload
    if ($request->hasFile('profile_picture')) {
        $file = $request->file('profile_picture');
        $filename = 'profile_picture_'.time().'_'.$file->getClientOriginalName();
        $destination = public_path('storage/user/');
        $file->move($destination, $filename);
        $profileData['profile_picture'] = url('public/storage/user/'.$filename);
    } elseif ($request->has('remove_profile_picture') && $profile->profile_picture) {
        $relativePath = str_replace(url('') . '/public/storage/', '', $profile->profile_picture);
        @unlink(public_path('storage/' . $relativePath));
        $profileData['profile_picture'] = null;
    }

    $profile->update($profileData);

    // Update contractor profile if user is a contractor
    if ($profile->user_type === 'contractor') {
        $contractorProfile = $user->contractorProfile;
        
        if (!$contractorProfile) {
            $contractorProfile = new ContractorProfile(['user_id' => $user->id]);
        }
        
        $contractorData = [
            'company_name' => $validatedData['company_name'],
            'business_license' => $validatedData['business_license'] ?? null,
            'years_experience' => $validatedData['years_experience'] ?? null,
            'insurance_info' => $validatedData['insurance_info'] ?? null,
            'specialties' => $validatedData['specialties'] ?? null,
            'service_areas' => $validatedData['service_areas'] ?? null,
            'about' => $validatedData['about'] ?? null,
            'website' => $validatedData['website'] ?? null,
        ];

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'logo_'.time().'_'.$file->getClientOriginalName();
            $destination = public_path('storage/member/');
            $file->move($destination, $filename);
            $contractorData['logo'] = url('public/storage/member/'.$filename);
        } elseif ($request->has('remove_logo') && $contractorProfile->logo) {
            $relativePath = str_replace(url('') . '/public/storage/', '', $contractorProfile->logo);
            @unlink(public_path('storage/' . $relativePath));
            $contractorData['logo'] = null;
        }

        $contractorProfile->fill($contractorData)->save();
    }

    return back()->with('success', 'Profile updated successfully');
}
    
    public function updateStatus(Request $request, $id)
    {
    $user = User::with(['profile', 'contractorProfile'])->findOrFail($id);

    $validated = $request->validate([
        'status' => 'required|in:active,suspended,deleted,pending',
    ]);

    try {
        if (!$user->profile) {
            return back()->with('error', 'User profile not found.');
        }

        $user->profile->update(['status' => $validated['status']]);

        return back()->with('success', 'Service status updated successfully');
    } catch (\Exception $e) {
        return back()->with('error', 'Error updating status: ' . $e->getMessage());
    }
}


    /**
     * Remove the specified user from storage.
     */
    public function destroy($id)
    {
        try {
            $user = User::with(['profile', 'contractorProfile'])->findOrFail($id);
            $user->delete();
            return redirect()->route('admin.users.index')
                ->with('success', 'User deleted successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }

    // public function update(Request $request, User $user)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
    //         'role' => 'required|exists:roles,id',
    //         'user_type' => 'required|in:consumer,contractor,admin'
    //     ]);

    //     $user->update([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //     ]);

    //     $user->roles()->sync($request->role);

    //     $user->profile()->update([
    //         'user_type' => $request->user_type,
    //         'first_name' => $request->first_name,
    //         'last_name' => $request->last_name,
    //     ]);

    //     return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
    // }

    // public function destroy(User $user)
    // {
    //     $user->delete();
    //     return redirect()->route('admin.users.index')->with('success', 'User deleted successfully');
    // }
}