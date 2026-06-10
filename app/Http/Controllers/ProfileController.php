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
     * Display the user's profile.
     */
    public function show(Request $request): View
    {
        return view('profile.show', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Display the user's profile edit form.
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
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();
        
        $user->fill([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // Profile Picture
        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_picture)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile_picture);
            }
            $user->profile_picture = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        $user->save();

        // Handle Instructor Data
        if ($user->role === 'instructor') {
            $instructorData = [
                'bio' => $validated['bio'] ?? $user->instructor?->bio,
                'certificates' => $validated['certificates'] ?? $user->instructor?->certificates,
            ];

            if ($request->hasFile('cv')) {
                 if ($user->instructor?->cv && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->instructor->cv)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($user->instructor->cv);
                 }
                 $instructorData['cv'] = $request->file('cv')->store('instructors/cv', 'public');
            }

            // Create or Update Instructor record
            $user->instructor()->updateOrCreate(
                ['user_id' => $user->id],
                $instructorData
            );
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Display the password change form.
     */
    public function editPassword(Request $request): View
    {
        return view('profile.password', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        $request->user()->update([
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }

    /**
     * Display the delete account confirmation page.
     */
    public function confirmDelete(Request $request): View
    {
        return view('profile.partials.delete-user-form', [
            'user' => $request->user(),
        ]);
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

        // Business Rules for Deletion
        
        // 1. Admin cannot delete themselves (or be deleted this way usually)
        if ($user->role === 'admin') {
            return back()->withErrors(['userDeletion' => 'Admin accounts cannot be deleted.']);
        }

        // 2. Instructors with published courses cannot be deleted
        // Assuming courses table has 'instructor_id' which is user_id based on Course model relation.
        // And status is 'published' based on Course scope.
        if ($user->role === 'instructor' && \App\Models\Course::where('instructor_id', $user->id)->where('status', 'published')->exists()) {
             return back()->withErrors(['userDeletion' => 'Cannot delete account. You have published courses.']);
        }

        // 3. Students with transactions cannot be deleted
        // Note: Transaction model/relationship does not exist yet. 
        // This is a placeholder for future implementation.
        // if ($user->role === 'student' && $user->transactions()->exists()) {
        //      return back()->withErrors(['userDeletion' => 'Cannot delete account. You have financial transactions.']);
        // }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
