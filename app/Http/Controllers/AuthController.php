<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if ($credentials['email'] === 'admin@gmail.com' && $credentials['password'] === 'admin123') {
            $admin = User::updateOrCreate(
                ['email' => 'admin@gmail.com'],
                [
                    'name' => 'Administrator',
                    'phone' => '081234567890',
                    'password' => Hash::make('admin123'),
                ]
            );

            Auth::login($admin, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')->with('success', 'Berhasil masuk sebagai admin.');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi tidak sesuai. Jika belum punya akun user, silakan register dahulu.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        if (Auth::user()->email === 'admin@gmail.com') {
            return redirect()->route('admin.dashboard')->with('success', 'Berhasil masuk sebagai admin.');
        }

        return redirect()->route('account')->with('success', 'Berhasil masuk. Selamat datang di akun customer.');
    }

    public function showRegister(): View
    {
        return view('register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('shop.index')->with('success', 'Akun berhasil dibuat. Silakan mulai belanja.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('shop.index')->with('success', 'Anda sudah keluar dari akun.');
    }
}
