<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Support\ArahPeran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): RedirectResponse|View
    {
        if (Auth::check()) {
            ArahPeran::bersihkanBasi(session(), Auth::user(), request()->getHost());

            return redirect()->intended(ArahPeran::dasbor(Auth::user()));
        }

        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        activity()->log('masuk');

        ArahPeran::bersihkanBasi($request->session(), Auth::user(), $request->getHost());

        return redirect()
            ->intended(ArahPeran::dasbor(Auth::user()))
            ->with('sukses', 'Selamat datang kembali, '.Auth::user()->name.'.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        activity()->log('keluar');

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('sukses', 'Anda sudah keluar dengan aman.');
    }
}
