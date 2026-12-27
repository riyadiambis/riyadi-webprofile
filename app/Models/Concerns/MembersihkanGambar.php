<?php

namespace App\Models\Concerns;

use App\Services\PembersihGambar;

/**
 * Menghapus berkas gambar dari disk saat barisnya dihapus atau gambarnya
 * diganti. Tanpa ini berkas lama menumpuk dan disk server pelan-pelan
 * penuh. Model pemakai menyebut kolomnya lewat kolomGambar().
 */
trait MembersihkanGambar
{
    /** @return array<int, string> */
    abstract protected function kolomGambar(): array;

    protected static function bootMembersihkanGambar(): void
    {
        static::updated(function (self $model): void {
            $lama = $baru = [];

            foreach ($model->kolomGambar() as $kolom) {
                if ($model->wasChanged($kolom)) {
                    $lama[] = $model->getOriginal($kolom);
                    $baru[] = $model->getAttribute($kolom);
                }
            }

            PembersihGambar::buang($lama, $baru);
        });

        static::deleted(function (self $model): void {
            PembersihGambar::buang(array_map($model->getAttribute(...), $model->kolomGambar()));
        });
    }
}
