<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */

    public function show(Request $request): View
    {
        return redirect()->route('profile.edit');
    }


    public function edit(Request $request): View
    {
        $user = $request->user()->load('team');
        
        // Merge profile data for ketua
        $profileData = [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
        ];
        
        if ($user->isKetua() && $user->team) {
            $profileData = array_merge($profileData, [
                'school_name' => $user->team->school_name,
                'mentor_name' => $user->team->mentor_name,
                'mentor_phone' => $user->team->mentor_phone,
                'level' => $user->team->level,
                'status' => $user->team->status,
                'member_count' => $user->team->member_count,
            ]);
        }
        
        return view('profile.edit', [
            'user' => $user,
            'profileData' => $profileData,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
$user = $request->user()->fill(array_merge($request->validated(), ['phone' => $request->input('phone')] ?? []));

if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.show')->with('status', 'profile-updated');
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
