<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Teks beranda. Daftar kunci beserta isi bawaannya ada di BAWAAN.
 *
 * Model bernama SiteText, tabelnya site_texts. Laravel menurunkan nama
 * tabel itu sendiri dari nama kelas, jadi tidak perlu $table.
 */
class SiteText extends Model
{
    /** Dipakai kalau kuncinya belum pernah diisi lewat panel. */
    public const BAWAAN = [
        'jabatan' => 'AI Engineer dan web developer',
        'perkenalan' => 'Aku membangun model AI dan memasangnya ke web, supaya usaha, sekolah, dan tim riset bisa langsung memakainya.',
        'cerita_judul' => 'Dulu aku tidak kuat lari 40 meter. Jadi aku lari 41.',
        'cerita_isi' => 'Dari satu meter itu aku belajar bahwa yang penting bukan langsung jauh, melainkan mau mulai lagi besoknya. Pita merah di halaman ini pengingatnya: janji dijaga sampai selesai.',
        'cerita_tautan' => 'https://youtu.be/jotUWA3JQlw',
        'penutup_judul' => 'Mari mulai bekerja sama.',
        'penutup' => 'Ceritakan kebutuhanmu. Aku bantu pilih langkah pertamanya.',
        'seo_deskripsi' => 'AI Engineer di Samarinda. Membangun model AI dan memasangnya ke web untuk usaha, sekolah, dan tim riset.',
    ];

    /** @return array<string, string> semua teks beranda, siap pakai di Blade */
    public static function semua(): array
    {
        return array_replace(self::BAWAAN, static::whereIn('kunci', array_keys(self::BAWAAN))->pluck('nilai_id', 'kunci')->all());
    }

    protected $fillable = [
        'kunci',
        'nilai_id',
        'nilai_en',
    ];

    /**
     * Versi bahasa Inggris kalau ada, jatuh ke bahasa Indonesia kalau
     * kosong, lihat docs/fitur/05-dwibahasa.md.
     *
     * Bahasa aktif datang dari app()->getLocale() yang ditetapkan
     * middleware SetLocale (Fase 5). Pemanggil boleh menyodorkan
     * bahasa sendiri untuk keperluan tertentu. PHP tidak mengizinkan
     * pemanggilan fungsi sebagai nilai default parameter, jadi
     * penggantinya dilakukan di badan fungsi.
     */
    public function nilai(?string $bahasa = null): string
    {
        $bahasa ??= app()->getLocale();

        if ($bahasa === 'en' && filled($this->nilai_en)) {
            return $this->nilai_en;
        }

        return $this->nilai_id;
    }
}
