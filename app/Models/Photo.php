<?php

namespace App\Models;

use App\Models\Concerns\Berurutan;
use App\Models\Concerns\MembersihkanGambar;
use App\Services\TurunanGambar;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Foto galeri.
 *
 * `gambar` menyimpan basis nama — direktori UUID tempat ketiga
 * turunan berada, tanpa nama turunan. Ketiga URL disusun oleh
 * TurunanGambar, bukan diturunkan lewat manipulasi string di sini.
 * Alasan lengkapnya di docs/keputusan.md (keputusan Fase 4).
 */
class Photo extends Model
{
    use Berurutan, MembersihkanGambar;

    protected $fillable = [
        'gambar',
        'caption',
        'diambil_pada',
        'urutan',
        'story_id',
        'tampil',
        'lebar',
        'tinggi',
    ];

    protected function casts(): array
    {
        return [
            'diambil_pada' => 'date',
            'tampil' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Ukuran asli dicatat supaya halaman bisa menyediakan tempat yang
        // pas sebelum fotonya selesai dimuat (tata letak tidak melompat).
        static::creating(function (self $photo): void {
            $berkas = Storage::disk(config('media.disk'))->path("{$photo->gambar}/thumb.webp");

            if (blank($photo->lebar) && is_file($berkas) && $ukuran = getimagesize($berkas)) {
                [$photo->lebar, $photo->tinggi] = $ukuran;
            }
        });
    }

    protected function kolomGambar(): array
    {
        return ['gambar'];
    }

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    /** Perbandingan lebar dan tinggi, 1 kalau ukurannya belum tercatat. */
    public function rasio(): float
    {
        return $this->lebar && $this->tinggi ? round($this->lebar / $this->tinggi, 3) : 1.0;
    }

    /**
     * Ketiga turunan gambar sekaligus (thumb/sedang/penuh),
     * disusun TurunanGambar dari basis nama yang tersimpan.
     * Grid publik memakai thumb, lightbox memakai penuh.
     *
     * @return array<string, string>
     */
    public function gambarUrls(): array
    {
        return TurunanGambar::urlDariBasis($this->gambar);
    }
}
