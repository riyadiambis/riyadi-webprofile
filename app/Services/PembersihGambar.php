<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

/**
 * Membuang direktori turunan gambar yang sudah tidak dipakai. Hanya
 * menyentuh direktori berpola `nama/UUID` buatan PipelineGambar, jadi
 * nilai kolom yang rusak tidak pernah bisa menghapus berkas lain.
 */
class PembersihGambar
{
    private const POLA = '#(?:^|/storage/)([a-z]+/[0-9a-f]{8}-(?:[0-9a-f]{4}-){3}[0-9a-f]{12})(?:/|"|$)#m';

    public static function buang(mixed $lama, mixed $masihDipakai = []): void
    {
        $disk = Storage::disk(config('media.disk'));

        foreach (array_diff(self::direktori($lama), self::direktori($masihDipakai)) as $direktori) {
            $disk->deleteDirectory($direktori);
        }
    }

    /**
     * Direktori gambar yang disebut di dalam nilai apa pun: path tunggal,
     * daftar path, atau HTML tulisan.
     *
     * @return array<int, string>
     */
    public static function direktori(mixed $nilai): array
    {
        $hasil = [];

        foreach (Arr::flatten([$nilai]) as $teks) {
            if (is_string($teks) && preg_match_all(self::POLA, $teks, $cocok)) {
                array_push($hasil, ...$cocok[1]);
            }
        }

        return array_values(array_unique($hasil));
    }
}
