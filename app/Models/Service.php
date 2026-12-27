<?php

namespace App\Models;

use App\Models\Concerns\Berurutan;
use App\Models\Concerns\MembersihkanGambar;
use App\Services\TurunanGambar;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Layanan yang ditawarkan, masing-masing punya halaman sendiri di /layanan/{slug}. */
class Service extends Model
{
    use Berurutan, MembersihkanGambar;

    protected $fillable = ['judul', 'slug', 'ringkasan', 'isi', 'alat', 'harga', 'gambar', 'tampil', 'urutan'];

    protected function casts(): array
    {
        return ['tampil' => 'boolean'];
    }

    protected function kolomGambar(): array
    {
        return ['gambar', 'isi'];
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /** @return array<string, string>|null */
    public function gambarUrls(): ?array
    {
        return filled($this->gambar) ? TurunanGambar::urlDari($this->gambar) : null;
    }
}
