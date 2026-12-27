<?php

namespace App\Providers;

use App\Models\Profile;
use App\Models\SiteText;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Kontak dan teks penutup dipakai di semua halaman publik.
        View::composer(['layouts.publik', 'beranda', 'project', 'journal', 'journal-tulisan', 'galeri', 'layanan', 'errors.404'], function (\Illuminate\View\View $view): void {
            $view->with(['profil' => Profile::ambil(), 'teks' => SiteText::semua()]);
        });

        // TLS berhenti di `tailscale serve`, jadi aplikasi hanya melihat HTTP.
        // Tautan tetap dibuat https kalau alamat resminya memang https.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
