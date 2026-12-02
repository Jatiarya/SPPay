#!/usr/bin/env bash
# Pemakaian: bash pasang.sh /path/ke/project-laravel-baru
set -euo pipefail
SUMBER="$(cd "$(dirname "$0")" && pwd)"
TUJUAN="${1:?Sebutkan folder project Laravel baru}"
[ -f "$TUJUAN/artisan" ] || { echo "Folder tujuan bukan project Laravel (file artisan tidak ada)."; exit 1; }
for item in app bootstrap config database resources routes tests vite.config.js; do
    cp -R "$SUMBER/$item" "$TUJUAN/"
done
grep -q '^SPP_NAMA_SEKOLAH' "$TUJUAN/.env" 2>/dev/null || { echo; cat "$SUMBER/.env.tambahan"; } >> "$TUJUAN/.env"
echo "File aplikasi disalin. Lanjutkan langkah di README-SPP.md."
