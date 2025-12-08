<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show settings page
     */
    public function index()
    {
        $user = auth()->user();
        return view('settings.index', compact('user'));
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update($validated);

        return redirect()->route('settings.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Password saat ini harus diisi',
            'current_password.current_password' => 'Password saat ini tidak sesuai',
            'password.required' => 'Password baru harus diisi',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'password.min' => 'Password minimal 8 karakter',
        ]);

        $user->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('settings.index')
            ->with('success', 'Password berhasil diperbarui!');
    }

    /**
     * Update theme preference
     */
    public function updateTheme(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'theme_preference' => 'required|in:light,dark,auto',
        ]);

        $user->update($validated);

        // Return with refresh flag to trigger client-side theme update
        return redirect()->route('settings.index')
            ->with('success', 'Preferensi tema berhasil diperbarui!')
            ->with('theme_changed', true);
    }
}
