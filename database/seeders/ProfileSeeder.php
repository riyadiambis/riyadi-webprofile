<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

/**
 * Tautan yang sudah lama tampil di web publik. Hanya mengisi yang masih
 * kosong. Nomor WhatsApp sengaja tidak ditulis di sini karena repo ini
 * publik, isi lewat panel.
 */
class ProfileSeeder extends Seeder
{
    private const AWAL = [
        'email' => 'rahmatriyadiambis@gmail.com',
        'github' => 'https://github.com/riyadiambis',
        'linkedin' => 'https://www.linkedin.com/in/riyadi-ofisharu',
        'instagram' => 'https://instagram.com/riyadi_ofisharu',
        'youtube' => 'https://www.youtube.com/@riyadi_ofisharuu',
    ];

    public function run(): void
    {
        $profil = Profile::ambil();

        $profil->update(array_filter(self::AWAL, fn (string $kolom) => blank($profil->$kolom), ARRAY_FILTER_USE_KEY));
    }
}
