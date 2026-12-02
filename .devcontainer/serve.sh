#!/usr/bin/env bash
# Menyalakan website di port 8000. Menunggu setup.sh selesai (vendor & .env siap) lebih dulu.
cd /workspace
until [ -f vendor/autoload.php ] && [ -f .env ] && [ -L public/storage ]; do sleep 3; done
exec php artisan serve --host=0.0.0.0 --port=8000
