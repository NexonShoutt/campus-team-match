<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Skill; // Penting

class ProfileController extends Controller
{
    // Menampilkan Halaman Edit
    public function edit(Request $request): View
    {
        $skills = Skill::all(); // Ambil semua skill untuk checkbox
        
        return view('profile.edit', [
            'user' => $request->user(),
            'skills' => $skills,
        ]);
    }

    // Update Skill (Fungsi Custom)
    public function updateSkills(Request $request): RedirectResponse
    {
        $request->validate([
            'bio' => ['nullable', 'string', 'max:500'],
            'skills' => ['array'],
            'skills.*' => ['exists:skills,id'],
            'is_available' => ['boolean'],
        ]);

        $user = $request->user();

        // Update Data Diri
        $user->update([
            'bio' => $request->bio,
            'is_available' => $request->has('is_available'), // Checkbox logic
        ]);

        // Update Relasi Skill
        $user->skills()->sync($request->skills ?? []);

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    // Fungsi Bawaan Breeze (Biarkan Saja)
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }
        $request->user()->save();
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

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