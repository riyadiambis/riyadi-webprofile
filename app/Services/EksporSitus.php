<?php

namespace App\Services;

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ProjectController;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use RuntimeException;

/**
 * Menulis seluruh halaman publik jadi berkas statis di satu folder.
 *
 * Controller dipanggil langsung, bukan lewat permintaan HTTP, supaya
 * sesi admin yang menekan tombolnya tidak ikut tersentuh. Gambar yang
 * disalin hanya yang benar-benar disebut di halaman, jadi gambar milik
 * draf dan isi yang disembunyikan tidak pernah ikut terbit.
 */
class EksporSitus
{
    /** @return int jumlah halaman yang ditulis */
    public function jalankan(string $tujuan): int
    {
        if (! is_file(public_path('build/manifest.json'))) {
            throw new RuntimeException('Aset belum dibangun. Jalankan `npm run build` dulu.');
        }

        File::deleteDirectory($tujuan);
        File::ensureDirectoryExists($tujuan);

        $halaman = $this->denganAlamatPublik(fn (): array => $this->render());

        foreach ($halaman as $alamat => $html) {
            // Kunci '404' otomatis jadi angka di PHP, jadi dibandingkan sebagai teks.
            $this->tulis($tujuan, (string) $alamat === '404' ? '404.html' : ltrim("{$alamat}/index.html", '/'), $html);
        }

        $this->salinGambar($tujuan, implode('', $halaman));

        File::copyDirectory(public_path('build'), "{$tujuan}/build");
        File::delete("{$tujuan}/build/manifest.json");

        // Vite menulis alamat font dari akar domain, padahal GitHub Pages
        // menaruh situsnya di subfolder. Dibuat relatif terhadap berkas CSS.
        foreach (File::glob("{$tujuan}/build/assets/*.css") as $css) {
            File::put($css, str_replace('/build/assets/', './', File::get($css)));
        }

        foreach (['ikon.svg', 'og.jpg', 'favicon.ico'] as $berkas) {
            File::copy(public_path($berkas), "{$tujuan}/{$berkas}");
        }

        foreach (config('situs.alihan') as $lama => $baru) {
            $this->tulis($tujuan, $lama, $this->halamanAlihan($baru));
        }

        $this->tulis($tujuan, 'sitemap.xml', $this->sitemap(array_map(strval(...), array_keys($halaman))));
        $this->tulis($tujuan, 'robots.txt', "User-agent: *\nAllow: /\nSitemap: ".config('situs.url_publik')."/sitemap.xml\n");
        $this->tulis($tujuan, '.nojekyll', '');

        return count($halaman);
    }

    /** @return array<string, string> alamat => HTML */
    private function render(): array
    {
        $halaman = [
            '' => app()->call([app(BerandaController::class), 'index']),
            'project' => app()->call([app(ProjectController::class), 'index']),
            'journal' => app()->call([app(JournalController::class), 'index']),
            'galeri' => app()->call([app(GaleriController::class), 'index']),
            '404' => view('errors.404'),
        ];

        foreach (Post::terbit()->pluck('slug') as $slug) {
            $halaman["journal/{$slug}"] = app()->call([app(JournalController::class), 'tulisan'], ['slug' => $slug]);
        }

        foreach (Service::tampil()->pluck('slug') as $slug) {
            $halaman["layanan/{$slug}"] = app()->call([app(LayananController::class), 'tampil'], ['slug' => $slug]);
        }

        // GitHub Pages menyajikan folder dengan garis miring di belakang.
        // Ditulis sekalian supaya pengunjung tidak kena alihan tiap klik.
        $pola = '#(='."[\"'])(".preg_quote(config('situs.url_publik'), '#').'(?:/(?:project|journal|galeri|layanan)(?:/[\w-]+)?)?)(?=["\'\#])#';

        return array_map(fn (View $view): string => preg_replace($pola, '$1$2/', $view->render()), $halaman);
    }

    private function denganAlamatPublik(callable $kerja): mixed
    {
        $publik = config('situs.url_publik');
        $diskLama = config('filesystems.disks.public.url');

        URL::forceRootUrl($publik);
        URL::forceScheme(parse_url($publik, PHP_URL_SCHEME));
        config(['filesystems.disks.public.url' => "{$publik}/storage"]);
        Storage::forgetDisk('public');

        try {
            return $kerja();
        } finally {
            URL::forceRootUrl(null);
            URL::forceScheme(str_starts_with((string) config('app.url'), 'https') ? 'https' : null);
            config(['filesystems.disks.public.url' => $diskLama]);
            Storage::forgetDisk('public');
        }
    }

    private function salinGambar(string $tujuan, string $html): void
    {
        preg_match_all('#/storage/([a-z]+/[0-9a-f-]{36}/[a-z]+\.webp)#', $html, $cocok);

        foreach (array_unique($cocok[1]) as $path) {
            $asal = Storage::disk('public')->path($path);

            if (! is_file($asal)) {
                throw new RuntimeException("Gambar [{$path}] dipakai di halaman tapi berkasnya tidak ada. Unggah ulang gambarnya.");
            }

            File::ensureDirectoryExists(dirname("{$tujuan}/storage/{$path}"));
            File::copy($asal, "{$tujuan}/storage/{$path}");
        }
    }

    /** @param array<int, string> $alamat */
    private function sitemap(array $alamat): string
    {
        $baris = collect($alamat)
            ->reject(fn (string $a): bool => $a === '404')
            ->map(fn (string $a): string => '<url><loc>'.e(config('situs.url_publik').($a === '' ? '/' : "/{$a}/")).'</loc></url>')
            ->join("\n");

        return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n{$baris}\n</urlset>\n";
    }

    private function halamanAlihan(string $baru): string
    {
        $url = e(config('situs.url_publik')."/{$baru}/");

        return "<!doctype html><html lang=\"id\"><head><meta charset=\"utf-8\"><title>Halaman pindah</title><link rel=\"canonical\" href=\"{$url}\"><meta http-equiv=\"refresh\" content=\"0; url={$url}\"></head><body><p>Halaman ini pindah ke <a href=\"{$url}\">{$url}</a>.</p></body></html>\n";
    }

    private function tulis(string $tujuan, string $berkas, string $isi): void
    {
        File::ensureDirectoryExists(dirname("{$tujuan}/{$berkas}"));
        File::put("{$tujuan}/{$berkas}", $isi);
    }
}
