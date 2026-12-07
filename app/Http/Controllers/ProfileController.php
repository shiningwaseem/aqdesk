<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->load('profile', 'role');

        return view('profile.show', compact('user'));
    }

    public function edit(Request $request)
    {
        $user = $request->user()->load('profile');

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'headline' => [
                'nullable',
                'string',
                'max:255',
            ],

            'institution' => [
                'nullable',
                'string',
                'max:255',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'bio' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Update Main User Account
        |--------------------------------------------------------------------------
        |
        | Email is intentionally NOT updated here.
        | Users cannot change their account email from Profile Settings.
        |
        */

        $user->update([
            'name' => $validated['name'],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Get/Create User Profile
        |--------------------------------------------------------------------------
        */

        $profile = $user->profile()->firstOrCreate([
            'user_id' => $user->id,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Profile Information
        |--------------------------------------------------------------------------
        */

        $profileData = [
            'headline' => $validated['headline'] ?? null,
            'institution' => $validated['institution'] ?? null,
            'location' => $validated['location'] ?? null,
            'bio' => $validated['bio'] ?? null,
        ];


        /*
        |--------------------------------------------------------------------------
        | Profile Picture Upload
        |--------------------------------------------------------------------------
        |
        | If the user uploads a new image:
        | 1. Delete the old avatar if it exists.
        | 2. Store the new image in storage/app/public/avatars.
        | 3. Save only the relative path in the database.
        |
        */

        if ($request->hasFile('avatar')) {

            if (
                $profile->avatar &&
                Storage::disk('public')->exists($profile->avatar)
            ) {
                Storage::disk('public')->delete($profile->avatar);
            }

            $profileData['avatar'] = $request
                ->file('avatar')
                ->store('avatars', 'public');
        }


        $profile->update($profileData);


        return redirect()
            ->route('profile.show')
            ->with(
                'success',
                'Profile updated successfully.'
            );
    }

    public function removeAvatar(Request $request)
    {
        $user = $request->user();

        $profile = $user->profile;

        if (!$profile || !$profile->avatar) {

            return redirect()
                ->route('profile.edit')
                ->with(
                    'success',
                    'No profile picture is currently set.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Delete Avatar File
        |--------------------------------------------------------------------------
        */

        if (
            Storage::disk('public')->exists($profile->avatar)
        ) {
            Storage::disk('public')->delete($profile->avatar);
        }


        /*
        |--------------------------------------------------------------------------
        | Clear Database Path
        |--------------------------------------------------------------------------
        */

        $profile->update([
            'avatar' => null,
        ]);


        return redirect()
            ->route('profile.edit')
            ->with(
                'success',
                'Profile picture removed successfully.'
            );
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $user = $request->user();

        $user->password = $validated['password'];
        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with(
                'success',
                'Password changed successfully.'
            );
    }
}