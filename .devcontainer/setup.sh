#!/usr/bin/env bash
# Dijalankan sekali saat codespace dibuat.
set -e
cd /workspace

composer install --no-interaction --prefer-dist

# .env tidak ada di GitHub (rahasia) → buat dari .env.example, arahkan ke container MySQL "db".
if [ ! -f .env ]; then
    cp .env.example .env
fi
if ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate --force
fi
sed -i 's/^DB_HOST=.*/DB_HOST=db/' .env
if [ -n "$CODESPACE_NAME" ]; then
    sed -i "s#^APP_URL=.*#APP_URL=https://${CODESPACE_NAME}-8000.${GITHUB_CODESPACES_PORT_FORWARDING_DOMAIN}#" .env
fi

php artisan migrate --force
# Isi data contoh hanya jika database masih kosong.
if [ "$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tail -n1)" = "0" ]; then
    php artisan db:seed --force
fi
php artisan storage:link || true
php artisan optimize:clear

echo "Selesai. Website: tab PORTS → port 8000. Login admin: lihat ADMIN_EMAIL / ADMIN_PASSWORD di .env"
