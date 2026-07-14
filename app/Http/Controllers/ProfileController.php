<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman pengaturan profil peserta.
     * Admin diarahkan ke dashboard.
     */
    public function edit(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        // Admin tidak boleh mengakses halaman ini — arahkan ke pengaturan khusus admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.profile.edit');
        }

        return view('profile.edit', compact('user'));
    }

    /**
     * Update informasi profil peserta (nama, email, telepon, bio, institusi, nim).
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone'       => ['nullable', 'string', 'max:20'],
            'bio'         => ['nullable', 'string', 'max:500'],
            'institution' => ['nullable', 'string', 'max:255'],
            'nim_nip'     => ['nullable', 'string', 'max:50'],
        ]);

        // Tandai email belum diverifikasi jika email berubah
        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }

        $user->fill($validated)->save();

        return Redirect::route('profile.edit')->with('success', 'Informasi profil berhasil diperbarui!');
    }

    /**
     * Upload / ganti foto profil peserta.
     */
    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'avatar.image'    => 'File harus berupa gambar.',
            'avatar.mimes'    => 'Format gambar harus JPG, PNG, atau WEBP.',
            'avatar.max'      => 'Ukuran foto maksimal 2MB.',
        ]);

        $user = $request->user();

        // Hapus avatar lama jika bukan default
        if ($user->avatar && file_exists(public_path('uploads/avatars/' . $user->avatar))) {
            unlink(public_path('uploads/avatars/' . $user->avatar));
        }

        // Simpan avatar baru ke public/uploads/avatars
        $file     = $request->file('avatar');
        $filename = 'avatar_' . $user->id . '_' . time() . '.' . $file->extension();
        $file->move(public_path('uploads/avatars'), $filename);

        $user->update(['avatar' => $filename]);

        return Redirect::route('profile.edit')->with('success', 'Foto profil berhasil diperbarui!');
    }

    /**
     * Ganti kata sandi peserta.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password'      => ['required', 'current_password'],
            'password'              => ['required', 'min:8', 'confirmed'],
            'password_confirmation' => ['required'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.min'                      => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed'                => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return Redirect::route('profile.edit')->with('success', 'Kata sandi berhasil diperbarui!');
    }

    /**
     * Hapus akun peserta.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.current_password' => 'Kata sandi tidak sesuai. Akun tidak dapat dihapus.',
        ]);

        $user = $request->user();
        Auth::logout();

        // Hapus avatar jika ada
        if ($user->avatar && file_exists(public_path('uploads/avatars/' . $user->avatar))) {
            unlink(public_path('uploads/avatars/' . $user->avatar));
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('success', 'Akun Anda telah berhasil dihapus.');
    }
}
