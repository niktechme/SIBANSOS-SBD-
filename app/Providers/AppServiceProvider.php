<?php

namespace App\Providers;

use App\Models\BerkasPengajuan;
use App\Models\PenerimaBantuan;
use App\Models\Pengajuan;
use App\Models\Program;
use App\Models\User;
use App\Policies\BerkasPengajuanPolicy;
use App\Policies\PenerimaBantuanPolicy;
use App\Policies\PengajuanPolicy;
use App\Policies\ProgramPolicy;
use App\Policies\UserPolicy;
use App\Support\ArahPeran;
use Carbon\Carbon;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale(config('app.locale', 'id'));

        // Pengunjung /login atau /register yang sudah masuk kembali ke
        // dasbor perannya (bukan '/' bawaan framework).
        RedirectIfAuthenticated::redirectUsing(
            fn (Request $request): string => ArahPeran::dasbor(Auth::user())
        );

        Gate::policy(Pengajuan::class, PengajuanPolicy::class);
        Gate::policy(Program::class, ProgramPolicy::class);
        Gate::policy(BerkasPengajuan::class, BerkasPengajuanPolicy::class);
        Gate::policy(PenerimaBantuan::class, PenerimaBantuanPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
