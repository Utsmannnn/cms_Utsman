<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['nullable', 'string', 'in:admin,user'],
        ]);

        $role = $request->input('role', 'user');
        $isConfirmedAdmin = 0;

        if ($role === 'admin') {
            // Cek apakah sudah ada admin induk yang dikonfirmasi di database
            $hasConfirmedAdmin = User::where('role', 'admin')->where('is_confirmed_admin', 1)->exists();
            if (!$hasConfirmedAdmin) {
                // Jika ini adalah admin pertama kali, otomatis konfirmasi (Admin Induk)
                $isConfirmedAdmin = 1;
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            'is_confirmed_admin' => $isConfirmedAdmin,
        ]);

        event(new Registered($user));

        // Jika user mendaftar sebagai admin dan perlu konfirmasi (bukan admin pertama)
        if ($role === 'admin' && $isConfirmedAdmin === 0) {
            return redirect()->route('login')->with('success', 'Pendaftaran akun administrator berhasil! Akun Anda sedang menunggu konfirmasi/persetujuan dari Admin Induk sebelum Anda dapat masuk.');
        }

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}
