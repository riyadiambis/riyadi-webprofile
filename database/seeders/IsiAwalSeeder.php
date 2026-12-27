<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Story;
use App\Services\PipelineGambar;
use App\Services\TurunanGambar;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

/**
 * Memindahkan isi web lama (branch gh-pages, 28 Des 2026) ke basis data.
 * Sekali jalan: tabel yang sudah berisi dilewati, jadi aman dijalankan
 * ulang dan tidak pernah menimpa isi yang diketik lewat panel.
 */
class IsiAwalSeeder extends Seeder
{
    public function run(PipelineGambar $pipeline): void
    {
        $isi = json_decode(file_get_contents(database_path('seeders/isi/awal.json')), true, flags: JSON_THROW_ON_ERROR);

        $gambar = fn (?string $nama, string $direktori): ?string => $nama === null ? null : $pipeline->proses(
            new UploadedFile(database_path("seeders/isi/gambar/{$nama}"), $nama, 'image/avif', null, true),
            $direktori,
        )['thumb'];

        if (Service::doesntExist()) {
            foreach ($isi['layanan'] as $baris) {
                Service::create([...$baris, 'gambar' => $gambar($baris['gambar'], 'layanan')]);
            }
        }

        if (Post::doesntExist()) {
            foreach ($isi['tulisan'] as $baris) {
                Post::create([...$baris, 'cover' => $gambar($baris['cover'], 'journal'), 'status' => 'terbit', 'dipin' => true]);
            }
        }

        if (Project::doesntExist()) {
            foreach ($isi['project'] as $baris) {
                Project::create([
                    ...Arr::except($baris, ['layanan', 'tulisan']),
                    'gambar' => array_map(fn (string $nama) => $gambar($nama, 'project'), $baris['gambar']),
                    'service_id' => Service::firstWhere('slug', $baris['layanan'])?->id,
                    'post_id' => Post::firstWhere('slug', $baris['tulisan'])?->id,
                ]);
            }
        }

        if (Story::doesntExist()) {
            foreach ($isi['cerita'] as $baris) {
                $cerita = Story::create([...Arr::except($baris, 'foto'), 'sampul' => $gambar($baris['sampul'], 'cerita')]);

                foreach ($baris['foto'] as $nomor => [$nama, $caption]) {
                    Photo::create([
                        'story_id' => $cerita->id,
                        'gambar' => TurunanGambar::basisDari($gambar($nama, 'galeri')),
                        'caption' => $caption,
                        'urutan' => $nomor + 1,
                    ]);
                }
            }
        }

        if (Experience::doesntExist()) {
            foreach ($isi['pengalaman'] as $baris) {
                Experience::create($baris);
            }
        }

        if (Certificate::doesntExist()) {
            foreach ($isi['sertifikat'] as $baris) {
                Certificate::create([...$baris, 'gambar' => $gambar($baris['gambar'], 'sertifikat')]);
            }
        }
    }
}
