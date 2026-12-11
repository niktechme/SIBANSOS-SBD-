<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Support\ArahPeran;
use App\Support\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): RedirectResponse|View
    {
        if (Auth::check()) {
            return redirect()->intended(ArahPeran::dasbor(Auth::user()));
        }

        if (! Pengaturan::registrasiBuka()) {
            return view('auth.register-tutup');
        }

        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        if (! Pengaturan::registrasiBuka()) {
            return redirect()->route('register')
                ->with('galat', 'Pendaftaran akun baru sedang ditutup sementara. Silakan masuk bila sudah punya akun.');
        }

        $user = User::create($request->only(['name', 'email', 'password']));
        $user->assignRole('Masyarakat');

        activity()->by($user)->log('mendaftar');

        Auth::login($user);
        $request->session()->regenerate();

        ArahPeran::bersihkanBasi($request->session(), $user, $request->getHost());

        return redirect()
            ->intended(ArahPeran::dasbor($user))
            ->with('sukses', 'Pendaftaran berhasil. Selamat datang, '.$user->name.'.');
    }
}
