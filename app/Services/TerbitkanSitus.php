<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Process\PendingProcess;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Mengekspor situs lalu mengirimnya ke cabang GitHub Pages. Tidak pernah
 * force-push: kalau cabangnya berubah di tempat lain, salinan lokal
 * disamakan dulu sebelum isinya diganti.
 */
class TerbitkanSitus
{
    private const CATATAN = 'terbit.json';

    public function __construct(private EksporSitus $ekspor) {}

    public function siap(): bool
    {
        return filled(config('situs.repo'));
    }

    /** @return bool false kalau tidak ada yang berubah sejak terbitan terakhir */
    public function jalankan(): bool
    {
        if (! $this->siap()) {
            throw new RuntimeException('SITUS_REPO belum diisi di .env, jadi belum ada tujuan untuk menerbitkan.');
        }

        // Dua klik beruntun tidak boleh menulis folder yang sama.
        $kunci = Cache::lock('terbitkan-situs', 300);

        if (! $kunci->get()) {
            throw new RuntimeException('Penerbitan sebelumnya masih berjalan. Tunggu sebentar.');
        }

        try {
            return $this->kirim();
        } finally {
            $kunci->release();
        }
    }

    public function terakhir(): ?Carbon
    {
        $waktu = json_decode((string) Storage::disk('local')->get(self::CATATAN), true)['waktu'] ?? null;

        return $waktu ? Carbon::parse($waktu) : null;
    }

    /** Ada tulisan terjadwal yang waktunya tiba setelah terbitan terakhir. */
    public function adaTulisanJatuhTempo(): bool
    {
        $terakhir = $this->terakhir();

        return $terakhir !== null && Post::terbit()->where('terbit_pada', '>', $terakhir)->exists();
    }

    private function kirim(): bool
    {
        $hasil = storage_path('app/private/situs-ekspor');
        $repo = storage_path('app/private/situs-repo');
        $cabang = config('situs.cabang');

        $jumlah = $this->ekspor->jalankan($hasil);

        if (! is_dir("{$repo}/.git")) {
            File::deleteDirectory($repo);
            $this->git(dirname($repo), ['clone', '--quiet', '--depth=1', '--branch', $cabang, '--', config('situs.repo'), $repo]);
        } else {
            $this->git($repo, ['fetch', '--quiet', '--depth=1', 'origin', $cabang]);
            $this->git($repo, ['reset', '--quiet', '--hard', 'FETCH_HEAD']);
        }

        foreach (File::directories($repo) as $folder) {
            if (basename($folder) !== '.git') {
                File::deleteDirectory($folder);
            }
        }

        File::delete(collect(File::files($repo, true))->map->getPathname()->all());
        File::copyDirectory($hasil, $repo);

        $this->git($repo, ['add', '--all']);

        $berubah = trim($this->git($repo, ['status', '--porcelain'])) !== '';

        if ($berubah) {
            $this->git($repo, ['commit', '--quiet', '-m', "Terbitkan {$jumlah} halaman dari panel"]);
            $this->git($repo, ['push', '--quiet', 'origin', "HEAD:{$cabang}"]);
        }

        Storage::disk('local')->put(self::CATATAN, json_encode(['waktu' => now()->toIso8601String()]));

        return $berubah;
    }

    /** @param array<int, string> $perintah */
    private function git(string $folder, array $perintah): string
    {
        $kunci = config('situs.kunci_ssh');

        $proses = Process::path($folder)
            ->timeout(120)
            ->when(filled($kunci), fn (PendingProcess $p) => $p->env([
                'GIT_SSH_COMMAND' => 'ssh -i '.escapeshellarg($kunci).' -o IdentitiesOnly=yes',
            ]))
            ->run(['git', '-c', 'user.name=Panel web profil', '-c', 'user.email=panel@localhost', ...$perintah]);

        if ($proses->failed()) {
            // Pesan lengkapnya masuk log, bukan layar, karena bisa memuat alamat server.
            report(new RuntimeException("git {$perintah[0]} gagal: ".$proses->errorOutput()));

            throw new RuntimeException("Langkah git {$perintah[0]} gagal. Rinciannya ada di storage/logs/laravel.log.");
        }

        return $proses->output();
    }
}
