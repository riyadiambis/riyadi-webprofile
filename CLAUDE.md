# CLAUDE.md

Panduan kerja untuk Claude Code di repositori ini. Baca berkas ini lebih dulu pada setiap sesi baru.

## Tentang proyek

Website pribadi Rahmat Riyadi: profil, project, journal, dan galeri. Di-hosting mandiri di home server Proxmox milik pemilik.

## Peran

Pemilik berperan sebagai pengambil keputusan produk dan penilai kode, bukan penulis kode. Karena itu:

- Jelaskan keputusan teknis dengan bahasa yang bisa dinilai tanpa membaca seluruh berkas.
- Kalau ada dua cara mengerjakan sesuatu dan pilihannya berdampak jangka panjang, tanyakan lebih dulu. Jangan pilih diam-diam.
- Jangan memasang paket pihak ketiga baru tanpa menyebutkan alasannya.

## Sumber kebenaran

Urutan wewenang jika terjadi perbedaan:

1. `docs/fitur/*.md` — spesifikasi rinci per fitur. Ini yang dieksekusi.
2. `docs/PRD.md` — konteks, keputusan teknis, model data, kriteria selesai.
3. `docs/ROADMAP.md` — urutan pengerjaan dan pemetaan fase ke berkas fitur.
4. `docs/design-tokens.md` — seluruh nilai visual.
5. `docs/keputusan.md` — keputusan implementasi yang tidak masuk PRD/ROADMAP tapi mengikat (mis. aturan penurunan path gambar, satu titik locale). Baca sebelum menyentuh area yang sudah pernah dikoreksi di sana, supaya tidak mengulang kesalahan yang sudah dicatat.

Kalau kode dan dokumen berbeda, dokumen yang benar. Kalau dokumen sendiri yang keliru, perbaiki dokumennya dalam PR yang sama, jangan diam-diam menyimpang.

## Lingkungan kerja

- Pengembangan dilakukan di laptop Windows lewat VS Code. Seluruh perintah `artisan`, `composer`, dan `npm` dijalankan di sana.
- PHP 8.4 atau lebih baru. Node 20 atau lebih baru.
- Home server hanya dipakai untuk deploy, dan baru tersentuh mulai Fase 6. Sebelum fase itu, jangan mengusulkan perintah yang harus dijalankan di server.
- Rincian penyiapan ada di `README.md`.

## Stack

Laravel versi terbaru, Filament, SQLite, Tailwind CSS, Caddy. Web publik diekspor statis ke GitHub Pages (docs/fitur/09-terbitkan.md).

- Database SQLite satu berkas. Jangan mengusulkan MySQL atau PostgreSQL.
- Halaman publik dirender di server dengan Blade. Bukan SPA.
- JavaScript seperlunya saja untuk slider, pergantian gambar, dan lightbox.

## Aturan koding

- Nama tabel dan model mengikuti konvensi Laravel: bahasa Inggris, tabel dalam bentuk jamak. Nama kolom dan rute publik memakai bahasa Indonesia sesuai PRD.
- Migrasi tidak boleh diedit setelah di-merge. Buat migrasi baru.
- Semua nilai warna, font, radius, dan bayangan diambil dari `docs/design-tokens.md` lewat konfigurasi Tailwind. Dilarang menulis nilai hex langsung di Blade.
- Tulis seed data contoh supaya halaman bisa diperiksa tanpa mengisi manual.

## Aturan testing

Pakai Pest, dan hanya sebagai smoke test. Aturan tetap yang berlaku di setiap fase:

- Setiap rute publik baru yang diperkenalkan fase itu punya test yang memastikan rute tersebut membalas 200.
- Ada test yang memastikan `php artisan migrate:fresh --seed` berjalan bersih dari nol.
- Tidak menulis unit test. Tidak menulis test untuk logika bisnis.
- Seluruh test wajib hijau sebelum meminta review. Laporkan hasilnya, jangan hanya menyatakan sudah lolos.

Tujuannya menangkap kerusakan besar, bukan mengejar cakupan. Kalau sebuah test mulai menguji detail perilaku, hapus test itu.

**Pengecualian tunggal:** `tests/Feature/SanitasiKontenTest.php`, dibuat di Fase 2B atas permintaan eksplisit pemilik. Sanitizer HTML adalah satu-satunya bagian proyek ini yang kalau salah, akibatnya keamanan (XSS), dan itu tidak kelihatan lewat pemeriksaan visual di browser seperti bug lain. Jangan jadikan ini alasan untuk mulai menulis unit test di tempat lain — kalau ada kebutuhan serupa di fase mendatang, tanyakan dulu ke pemilik sebelum menambah test di luar smoke test.

## Alur kerja

Satu fase roadmap sama dengan satu branch dan satu pull request. Nama branch: `fase-N-nama-singkat`, contoh `fase-1-fondasi`.

Sebelum minta review, jalankan pemeriksaan sendiri terhadap kriteria lolos fase itu dan laporkan hasilnya.

Di akhir setiap fase, tulis ringkasan berisi: apa yang berubah, keputusan apa yang diambil, dan apa yang perlu diperiksa pemilik lewat browser.

## Larangan

- Jangan mengerjakan fitur di luar fase yang sedang berjalan, meskipun terlihat sepele.
- Jangan menambahkan komentar pengunjung, pendaftaran pengguna, atau terjemahan otomatis. Ketiganya sudah ditolak.
- Jangan menaruh kredensial atau berkas `.env` ke dalam repositori.
- Dilarang force-push ke `main` dalam keadaan apa pun tanpa izin pemilik lebih dulu. Ke branch fitur milik sendiri boleh.
- Jangan mengambil kredensial dari Windows Credential Manager, keyring, atau penyimpanan sistem lain. Kalau butuh autentikasi dan gagal, hentikan pekerjaan dan minta pemilik yang menjalankan perintahnya.
- Jangan menghapus direktori `.git` atau membubarkan repositori tanpa izin pemilik lebih dulu.
- Dilarang menjalankan perintah yang mematikan proses secara menyeluruh berdasarkan nama program (`taskkill /IM`, `killall`, dan sejenisnya). Matikan hanya proses yang dibuat sendiri, dengan PID yang diketahui. Kalau perlu mematikan proses lain, berhenti dan minta izin dulu.
- Dilarang menjalankan perintah yang efeknya keluar dari folder project tanpa izin, termasuk mengubah pengaturan sistem, mematikan layanan, dan menghapus berkas di luar repo.
