<?php

use App\Models\Post;
use App\Models\Profile;
use App\Models\Service;
use App\Models\User;

/*
 | Smoke test rute publik dan panel. Hanya memeriksa halaman hidup dan
 | aturan yang kalau rusak tidak terlihat sekilas, lihat CLAUDE.md.
 */

it('membalas 200 pada rute publik meski basis data kosong', function (string $url) {
    $this->get($url)->assertOk();
})->with(['/', '/project', '/journal', '/galeri']);

it('membalas 200 pada layanan yang tampil dan 404 pada yang disembunyikan', function () {
    Service::create(['judul' => 'A', 'slug' => 'a', 'ringkasan' => 'r', 'tampil' => true]);
    Service::create(['judul' => 'B', 'slug' => 'b', 'ringkasan' => 'r', 'tampil' => false]);

    $this->get('/layanan/a')->assertOk();
    $this->get('/layanan/b')->assertNotFound();
});

it('tidak membuka tulisan yang tanggal terbitnya belum tiba', function () {
    Post::create(['judul' => 'Besok', 'slug' => 'besok', 'ringkasan' => 'r', 'konten' => '<p>x</p>', 'status' => 'terbit', 'terbit_pada' => now()->addDay()]);

    $this->get('/journal/besok')->assertNotFound();
    $this->get('/journal')->assertDontSee('Besok');
});

it('hanya menampilkan tombol WhatsApp kalau nomornya diisi', function () {
    $this->get('/')->assertDontSee('wa.me');

    Profile::ambil()->update(['whatsapp' => '0812-3456-7890']);

    $this->get('/')->assertSee('https://wa.me/6281234567890', escape: false);
});

it('mengarahkan panel ke halaman login saat belum masuk', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/login')->assertOk()->assertSee(route('beranda'), escape: false);
});

it('membuka semua menu panel untuk admin', function (string $url) {
    $this->actingAs(User::factory()->create(['email' => config('admin.email')]))
        ->get("/admin{$url}")
        ->assertOk();
})->with(['', '/beranda', '/services', '/projects', '/posts', '/stories', '/photos', '/experiences', '/certificates', '/profile']);
