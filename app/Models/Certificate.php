<?php

namespace App\Models;

use App\Models\Concerns\Berurutan;
use App\Models\Concerns\MembersihkanGambar;
use App\Services\TurunanGambar;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Sertifikat. Yang punya gambar ikut tampil sebagai tumpukan di beranda. */
class Certificate extends Model
{
    use Berurutan, MembersihkanGambar;

    protected $fillable = ['nama', 'penerbit', 'terbit_pada', 'berlaku_sampai', 'tautan_cek', 'gambar', 'tampil', 'urutan'];

    protected function casts(): array
    {
        return ['tampil' => 'boolean', 'terbit_pada' => 'date', 'berlaku_sampai' => 'date'];
    }

    protected function kolomGambar(): array
    {
        return ['gambar'];
    }

    /** Sudah lewat atau tinggal 60 hari lagi, untuk pengingat di panel. */
    public function scopeHampirHabis(Builder $query): Builder
    {
        return $query->whereNotNull('berlaku_sampai')->whereDate('berlaku_sampai', '<=', now()->addDays(60));
    }

    public function keterangan(): string
    {
        return collect([
            $this->penerbit,
            $this->terbit_pada?->locale('id')->translatedFormat('F Y'),
            // Tanggalnya ditulis apa adanya, bukan "masih berlaku", karena
            // halaman statis tidak berubah sendiri saat masanya lewat.
            $this->berlaku_sampai ? 'berlaku sampai '.$this->berlaku_sampai->locale('id')->translatedFormat('j F Y') : null,
        ])->filter()->join(', ');
    }

    /** @return array<string, string>|null */
    public function gambarUrls(): ?array
    {
        return filled($this->gambar) ? TurunanGambar::urlDari($this->gambar) : null;
    }
}
