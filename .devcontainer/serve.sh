#!/usr/bin/env bash
# Perintah utama container "app": menyalakan website di port 8000 setiap codespace menyala.
# Menunggu setup.sh selesai (vendor, .env, storage link) lebih dulu.
cd /workspace
until [ -f vendor/autoload.php ] && [ -f .env ] && [ -L public/storage ]; do sleep 3; done
exec php artisan serve --host=0.0.0.0 --port=8000
