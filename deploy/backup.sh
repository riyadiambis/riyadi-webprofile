#!/usr/bin/env bash
# Backup harian: berkas SQLite + direktori storage publik (gambar).
# Dijalankan systemd timer webprofil-backup.timer sebagai root.
set -euo pipefail

APP="/var/www/webprofil"
TUJUAN="/var/backups/webprofil"
SIMPAN_HARI=14

hari_ini="$(date +%Y-%m-%d)"
folder="${TUJUAN}/${hari_ini}"
mkdir -p "${folder}"

# .backup lebih aman dari cp: tetap konsisten walau situs sedang menulis
sqlite3 "${APP}/database/database.sqlite" ".backup '${folder}/database.sqlite'"
tar -czf "${folder}/storage-public.tar.gz" -C "${APP}/storage/app" public

# Buang backup lebih tua dari SIMPAN_HARI, hanya folder bernama tanggal
find "${TUJUAN}" -mindepth 1 -maxdepth 1 -type d -name '20[0-9][0-9]-[0-9][0-9]-[0-9][0-9]' \
	-mtime "+${SIMPAN_HARI}" -exec rm -rf -- {} +

echo "Backup selesai: ${folder}"
