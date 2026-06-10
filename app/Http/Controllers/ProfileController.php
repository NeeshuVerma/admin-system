<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'profile_photo' => 'image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $user = auth()->user();

        if ($request->hasFile('profile_photo')) {

            // old delete
            if ($user->profile_photo) {
                Storage::delete('public/'.$user->profile_photo);
            }

            // new upload
            $path = $request->file('profile_photo')
                ->store('profile_photos', 'public');

            $user->profile_photo = $path;
            $user->save();
        }

        return back()->with('success', 'Profile updated');
    }

    /**
     * Delete the user's account.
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
