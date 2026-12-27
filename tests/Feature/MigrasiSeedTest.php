<?php

use App\Models\Certificate;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Story;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

/*
 | Membuktikan basis data bisa dibangun dari nol, setiap baris bergambar
 | punya berkasnya di disk, dan menjalankan seeder dua kali tidak
 | menimpa atau menggandakan isi.
 */

it('membangun basis data dari nol beserta gambarnya, dan aman diulang', function () {
    Storage::fake('public');
    config(['admin.password' => 'sandi-untuk-test']);

    expect(Artisan::call('migrate:fresh', ['--seed' => true]))->toBe(0);

    $jumlah = fn (): array => array_map(fn (string $m) => $m::count(), [User::class, Service::class, Post::class, Project::class, Story::class, Photo::class, Certificate::class]);
    $awal = $jumlah();

    expect($awal)->toBe([1, 4, 3, 18, 7, 65, 6]);

    $disk = Storage::disk('public');
    $path = [
        ...Photo::pluck('gambar')->map(fn (string $basis) => "{$basis}/penuh.webp"),
        ...Project::all()->flatMap->gambar,
        ...Post::pluck('cover'), ...Service::pluck('gambar'), ...Story::pluck('sampul'),
        ...Certificate::whereNotNull('gambar')->pluck('gambar'),
    ];

    foreach ($path as $berkas) {
        expect($disk->exists($berkas))->toBeTrue();
    }

    Service::first()->update(['judul' => 'Sudah disunting']);
    Artisan::call('db:seed');

    expect($jumlah())->toBe($awal)
        ->and(Service::first()->judul)->toBe('Sudah disunting');
});
