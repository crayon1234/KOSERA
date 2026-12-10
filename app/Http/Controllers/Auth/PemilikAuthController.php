<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PemilikKos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PemilikAuthController extends Controller
{
    // ----------------------------------------------------------------
    // Form Login
    // ----------------------------------------------------------------
    public function showLogin()
    {
        if (Auth::guard('pemilik')->check()) {
            return redirect()->route('pemilik.dashboard');
        }
        return view('auth.login');
    }

    // ----------------------------------------------------------------
    // Proses Login
    // ----------------------------------------------------------------
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('pemilik')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()
                ->intended(route('pemilik.dashboard'))
                ->with('success', '✅ Selamat datang kembali, ' . Auth::guard('pemilik')->user()->nama . '!');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah. Silakan coba lagi.']);
    }

    // ----------------------------------------------------------------
    // Form Register
    // ----------------------------------------------------------------
    public function showRegister()
    {
        if (Auth::guard('pemilik')->check()) {
            return redirect()->route('pemilik.dashboard');
        }
        return view('auth.register');
    }

    // ----------------------------------------------------------------
    // Proses Register
    // ----------------------------------------------------------------
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama'                  => 'required|string|min:3|max:100',
            'email'                 => 'required|email|unique:pemilik_kos,email',
            'no_wa'                 => ['required', 'string', 'regex:/^(08|62)[0-9]{8,12}$/'],
            'password'              => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',
        ], [
            'nama.required'         => 'Nama wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.unique'          => 'Email sudah terdaftar, silakan login.',
            'no_wa.required'        => 'Nomor WhatsApp wajib diisi.',
            'no_wa.regex'           => 'Nomor harus diawali 08 atau 62.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        $pemilik = PemilikKos::create([
            'nama'     => $validated['nama'],
            'email'    => $validated['email'],
            'no_wa'    => $validated['no_wa'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::guard('pemilik')->login($pemilik);
        $request->session()->regenerate();

        return redirect()
            ->route('pemilik.dashboard')
            ->with('success', '🎉 Akun berhasil dibuat! Selamat datang, ' . $pemilik->nama . '!');
    }

    // ----------------------------------------------------------------
    // Logout
    // ----------------------------------------------------------------
    public function logout(Request $request)
    {
        Auth::guard('pemilik')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('beranda')
            ->with('success', '👋 Anda berhasil logout.');
    }
}
