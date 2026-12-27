# Fitur 09: Terbitkan

Panel dan basis data hidup di mimi, web publik hidup di GitHub Pages. Tombol **Terbitkan** di halaman Ringkasan mengubah isi panel menjadi berkas statis lalu mengirimnya ke cabang `gh-pages`.

## Kenapa begini
- Web publik tetap hidup saat listrik atau internet kos mati.
- Panel tidak pernah terbuka ke internet.
- Kekurangannya, web publik tidak bisa menerima form. Kontak lewat WhatsApp dan email.

## Aturan
- Yang terbit hanya isi berstatus terbit atau tampil. Gambar milik draf tidak ikut.
- Tulisan bertanggal ke depan terbit sendiri lewat jadwal tiap jam.
- Tidak pernah force-push. Folder di cabang `gh-pages` selain yang diawali titik diganti seluruhnya tiap terbit, jadi jangan menyunting cabang itu dengan tangan.
- Alamat lama (`project.html`, `tulisan.html`, dan lainnya) dialihkan lewat daftar `alihan` di `config/situs.php`.

## Memasang di server
1. Isi `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<alamat tailscale>`, `SESSION_SECURE_COOKIE=true`, dan baris `SITUS_*`.
2. Buat kunci khusus: `sudo -u www-data ssh-keygen -t ed25519 -f /var/www/.ssh/webprofil_terbitkan -N ''`.
3. Tempel isi berkas `.pub` ke GitHub, Settings repo, Deploy keys, centang **Allow write access**. Kunci ini hanya berlaku untuk repo ini.
4. Kenalkan GitHub sekali: `sudo -u www-data ssh -T git@github.com`. Cocokkan sidik jarinya dengan yang ada di dokumentasi GitHub sebelum menjawab yes.
5. Isi `IP_MIMI` untuk Caddy, lalu di host mimi jalankan `tailscale serve --bg --https=<port> http://<ip container>:8081`. Jangan memakai `funnel`.
6. Aktifkan `webprofil-jadwal.timer`, dan pasang `deploy/cadangkan-dari-mimi.sh` di host sebagai jadwal harian.
7. Isi awal: `php artisan migrate --force && php artisan db:seed --force`. Aman diulang, tabel yang sudah berisi dilewati.
8. Login pertama langsung diminta memasang aplikasi autentikator. Simpan kode pemulihannya di luar server.

## Memeriksa tanpa menerbitkan
`php artisan situs:ekspor` menulis hasilnya ke `storage/app/private/situs-ekspor`.
