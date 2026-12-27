# Design Tokens

Tampilan "malam ke pagi" (22 Des 2026), menggantikan gaya buku tulis yang sudah dihapus. Seluruh nilainya hidup di blok `@theme` dalam `resources/css/app.css`. Berkas itu yang jadi acuan, jangan menulis hex langsung di Blade.

## Aturan
- Halaman dimulai dari malam (hero ungu gelap) dan berakhir pagi (kaki biru langit). Pita merah menyambung bagiannya.
- Judul besar: Dela Gothic One. Selebihnya: Plus Jakarta Sans.
- Ukuran huruf memakai rem. Paling kecil 14px, isi 16px. Jangan memakai `zoom` atau ukuran huruf yang murni vw, karena membuat zoom browser tidak berfungsi.
- Tombol dan tautan yang berdiri sendiri minimal 44px.
- Satu susunan untuk semua layar. Titik ubahnya 640px (tablet), 1024px (laptop), 1280px (pita di sisi kiri).
- Menu hanya satu (`partials/menu`). Isi, urutan, dan gayanya sama di semua halaman. Yang sedang dibuka selalu ditandai pil gelap yang bergeser. Jangan membuat menu kedua.
- Warna kartu project dipilih dari daftar `Project::WARNA`. Warna gelap wajib didaftarkan juga di `WARNA_GELAP` supaya teksnya jadi putih.
- Gerak berhenti saat pengunjung memilih "kurangi gerakan" dan saat bagiannya tidak terlihat.
