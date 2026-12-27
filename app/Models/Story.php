<?php

namespace App\Models;

use App\Models\Concerns\Berurutan;
use App\Models\Concerns\MembersihkanGambar;
use App\Services\TurunanGambar;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Satu cerita di galeri: judul, pengantar, sampul, dan kumpulan fotonya. */
class Story extends Model
{
    use Berurutan, MembersihkanGambar;

    protected $fillable = ['judul', 'slug', 'label', 'isi', 'sampul', 'fokus', 'utama', 'tampil', 'urutan'];

    protected function casts(): array
    {
        return ['tampil' => 'boolean', 'utama' => 'boolean', 'fokus' => 'integer'];
    }

    protected function kolomGambar(): array
    {
        return ['sampul'];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderBy('urutan')->orderBy('id');
    }

    public function fotoTampil(): HasMany
    {
        return $this->photos()->where('tampil', true);
    }

    /** Tanpa sampul, foto pertamanya yang dipakai. @return array<string, string>|null */
    public function sampulUrls(): ?array
    {
        if (filled($this->sampul)) {
            return TurunanGambar::urlDari($this->sampul);
        }

        return $this->fotoTampil->first()?->gambarUrls();
    }
}
