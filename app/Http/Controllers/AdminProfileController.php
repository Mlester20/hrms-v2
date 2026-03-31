<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminProfileController extends Controller
{
    /**
     * Display the admin's profile form.
     */
    public function edit(Request $request): View
    {
        return view('admin.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the admin's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Remove password fields for now, we'll handle them separately
        $profileData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        // Handle profile picture upload
        if ($request->hasFile('profile')) {
            $file = $request->file('profile');
            
            // Delete old profile picture if exists
            if ($request->user()->profile && Storage::disk('public')->exists($request->user()->profile)) {
                Storage::disk('public')->delete($request->user()->profile);
            }

            // Store new profile picture
            $path = $file->store('profiles', 'public');
            $profileData['profile'] = $path;
        }

        $request->user()->fill($profileData);

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        // Update password if provided
        if (!empty($validated['password'])) {
            $request->user()->update([
                'password' => bcrypt($validated['password']),
            ]);
        }

        return Redirect::route('admin.profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the admin's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
