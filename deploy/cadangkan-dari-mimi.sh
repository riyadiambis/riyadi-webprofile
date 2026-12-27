#!/usr/bin/env bash
# Dijalankan di HOST mimi, bukan di dalam container, supaya salinannya
# tersimpan di disk lain. Pasang sebagai /usr/local/bin/cadangkan-webprofil.
#
# Pakai: cadangkan-webprofil <nomor-container> [folder-tujuan]
set -euo pipefail

CT="${1:?Sebutkan nomor container, contoh: cadangkan-webprofil 220}"
TUJUAN="${2:-/mnt/hdd/cadangan-webprofil}"
SIMPAN_HARI=30

# Kalau HDD-nya tidak terpasang, jangan diam-diam menulis ke disk sistem.
if [[ "${TUJUAN}" == /mnt/hdd/* ]] && ! mountpoint -q /mnt/hdd; then
	echo "HDD arsip tidak terpasang di /mnt/hdd. Cadangan dibatalkan." >&2
	exit 1
fi

hari_ini="$(date +%Y-%m-%d)"
folder="${TUJUAN}/${hari_ini}"
mkdir -p "${folder}"
chmod 700 "${TUJUAN}"

pct exec "${CT}" -- /var/www/webprofil/deploy/backup.sh </dev/null

for berkas in database.sqlite storage-public.tar.gz; do
	pct pull "${CT}" "/var/backups/webprofil/${hari_ini}/${berkas}" "${folder}/${berkas}"
done

# Cadangan yang tidak bisa dibuka sama saja dengan tidak punya cadangan.
[[ "$(sqlite3 "${folder}/database.sqlite" 'PRAGMA integrity_check;')" == "ok" ]]
tar -tzf "${folder}/storage-public.tar.gz" >/dev/null

find "${TUJUAN}" -mindepth 1 -maxdepth 1 -type d -name '20[0-9][0-9]-[0-9][0-9]-[0-9][0-9]' \
	-mtime "+${SIMPAN_HARI}" -exec rm -rf -- {} +

echo "Cadangan aman di ${folder}"
