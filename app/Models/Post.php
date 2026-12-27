<?php

namespace App\Models;

use App\Models\Concerns\MembersihkanGambar;
use App\Services\TurunanGambar;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Tulisan journal.
 *
 * Nama kelas dan relasi mengikuti konvensi Laravel, nama kolom bahasa
 * Indonesia sesuai docs/PRD.md bagian 6.
 */
class Post extends Model
{
    use MembersihkanGambar;

    protected $fillable = [
        'judul',
        'topik',
        'slug',
        'ringkasan',
        'konten',
        'cover',
        'tautan_project',
        'label_tautan',
        'status',
        'dipin',
        'terbit_pada',
    ];

    protected function casts(): array
    {
        return [
            'dipin' => 'boolean',
            'terbit_pada' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Terbit tanpa tanggal berarti terbit sekarang.
        static::saving(function (self $post): void {
            if ($post->status === 'terbit' && blank($post->terbit_pada)) {
                $post->terbit_pada = now();
            }
        });
    }

    protected function kolomGambar(): array
    {
        return ['cover', 'konten'];
    }

    /**
     * Project yang menautkan dirinya ke tulisan ini.
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Hanya tulisan berstatus terbit yang tanggalnya sudah tiba. Draf dan
     * tulisan terjadwal tidak boleh bisa diakses lewat
     * URL publik, jadi halaman publik (Fase 2B) wajib menyaring lewat
     * scope ini di query, bukan menyembunyikannya di tampilan saja.
     */
    public function scopeTerbit(Builder $query): Builder
    {
        return $query->where('status', 'terbit')->where('terbit_pada', '<=', now());
    }

    /**
     * URL turunan thumb sampul, dipakai kartu daftar journal. `cover`
     * menyimpan path thumb secara langsung, lihat PipelineGambar.
     */
    public function sampulUrl(): ?string
    {
        return $this->sampulUrls()['thumb'] ?? null;
    }

    /**
     * Ketiga turunan sampul sekaligus (thumb/sedang/penuh), diturunkan
     * dari path yang tersimpan lewat TurunanGambar. sampulUrl() di atas
     * tinggal mengambil satu darinya, supaya logikanya satu tempat.
     *
     * @return array<string, string>|null
     */
    public function sampulUrls(): ?array
    {
        return $this->cover ? TurunanGambar::urlDari($this->cover) : null;
    }

    /**
     * Tanggal terbit yang dirender publik, dikunci ke locale Indonesia
     * di satu tempat ini — bukan app()->getLocale(). Journal tidak
     * ikut dwibahasa (docs/fitur/05-dwibahasa.md), jadi tanggalnya
     * tidak boleh ikut berubah saat pengalih bahasa ditekan, meski
     * app()->setLocale('en') dari SetLocale ikut menyebar ke Carbon.
     * Dipakai kartu-post dan halaman tulisan, satu tempat saja.
     */
    public function tanggalTerbit(): ?string
    {
        return $this->terbit_pada?->locale('id')->translatedFormat('d F Y');
    }
}
