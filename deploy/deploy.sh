#!/usr/bin/env bash
# Deploy ulang setelah ada perubahan di branch main.
# Jalankan sebagai root di container: sudo /var/www/webprofil/deploy/deploy.sh
#
# Sengaja TIDAK ada migrate:fresh di sini: perintah itu menghapus seluruh isi
# yang diketik lewat panel. Lihat docs/fitur/06-deploy.md.
set -euo pipefail

APP="/var/www/webprofil"
cd "${APP}"

sebagai_web() {
	runuser -u www-data -- env HOME=/var/www "$@"
}

trap 'echo "Deploy GAGAL. Situs masih mode perbaikan. Perbaiki errornya, lalu jalankan: runuser -u www-data -- php artisan up"' ERR

sebagai_web php artisan down --retry=15 || true

sebagai_web git pull --ff-only
sebagai_web composer install --no-dev --optimize-autoloader --no-interaction
sebagai_web npm ci
sebagai_web npm run build

sebagai_web php artisan migrate --force
[ -L public/storage ] || sebagai_web php artisan storage:link
sebagai_web php artisan filament:assets
sebagai_web php artisan optimize
sebagai_web php artisan filament:optimize

systemctl reload php8.4-fpm
sebagai_web php artisan up

echo "Deploy selesai."
