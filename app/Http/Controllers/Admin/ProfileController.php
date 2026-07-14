<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman pengaturan profil admin.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('admin.profile.edit', compact('user'));
    }

    /**
     * Update informasi dasar profil admin.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($validated);

        return redirect()->route('admin.profile.edit')->with('success', 'Profil admin berhasil diperbarui!');
    }

    /**
     * Ganti/upload avatar admin.
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'avatar.image' => 'File harus berupa gambar.',
            'avatar.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'avatar.max'   => 'Ukuran foto maksimal 2MB.',
        ]);

        $user = Auth::user();

        // Hapus avatar lama jika ada
        if ($user->avatar && file_exists(public_path('uploads/avatars/' . $user->avatar))) {
            @unlink(public_path('uploads/avatars/' . $user->avatar));
        }

        // Upload avatar baru
        $file = $request->file('avatar');
        $filename = 'avatar_admin_' . $user->id . '_' . time() . '.' . $file->extension();
        $file->move(public_path('uploads/avatars'), $filename);

        $user->update(['avatar' => $filename]);

        return redirect()->route('admin.profile.edit')->with('success', 'Foto profil admin berhasil diperbarui!');
    }

    /**
     * Ubah password admin.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'      => ['required', 'current_password'],
            'password'              => ['required', Password::defaults(), 'confirmed'],
            'password_confirmation' => ['required'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.min'                      => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed'                => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.profile.edit')->with('success', 'Kata sandi admin berhasil diperbarui!');
    }
}
