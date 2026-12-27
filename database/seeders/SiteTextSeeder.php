<?php

namespace Database\Seeders;

use App\Models\SiteText;
use Illuminate\Database\Seeder;

/** Mengisi teks beranda yang belum ada, tidak menimpa yang sudah disunting. */
class SiteTextSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SiteText::BAWAAN as $kunci => $nilai) {
            SiteText::firstOrCreate(['kunci' => $kunci], ['nilai_id' => $nilai]);
        }
    }
}
