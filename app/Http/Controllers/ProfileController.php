<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function form()
    {
        return view('profile.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'       => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'phone_number'    => 'required|string|max:20',
            'address'         => 'required|string',
            'birth_date'      => 'required|date',
            'birth_place'     => 'required|string|max:255',
            'profile_picture' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $picturePath = $request->file('profile_picture')->store('profiles', 'public');

        Profile::create(array_merge($validated, [
            'user_id'         => auth()->id(),
            'profile_picture' => $picturePath,
            'inputted_by'     => auth()->user()->name,  // save admin name
        ]));

        return redirect()->route('profile.summary')->with('success', 'Profile added successfully.');
    }

    public function summary()
    {
        $profiles = Profile::latest()->get();
        return view('profile.summary', compact('profiles'));
    }

    public function table()
    {
        $profiles = Profile::latest()->get();
        return view('profile.table', compact('profiles'));
    }

    public function edit(Profile $profile)
    {
        return view('profile.edit', compact('profile'));
    }

    public function update(Request $request, Profile $profile)
    {
        $validated = $request->validate([
            'full_name'       => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'phone_number'    => 'required|string|max:20',
            'address'         => 'required|string',
            'birth_date'      => 'required|date',
            'birth_place'     => 'required|string|max:255',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('profile_picture')) {
            if ($profile->profile_picture) {
                Storage::disk('public')->delete($profile->profile_picture);
            }
            $validated['profile_picture'] = $request->file('profile_picture')->store('profiles', 'public');
        }

        $profile->update(array_merge($validated, [
            'inputted_by' => auth()->user()->name,  // update with editor's name
        ]));

        return redirect()->route('profile.summary')->with('success', 'Profile updated successfully.');
    }

    public function destroy(Profile $profile)
    {
        if ($profile->profile_picture) {
            Storage::disk('public')->delete($profile->profile_picture);
        }

        $profile->delete();

        return redirect()->route('profile.summary')->with('success', 'Profile deleted successfully.');
    }
}