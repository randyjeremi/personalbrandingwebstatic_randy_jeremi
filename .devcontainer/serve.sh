#!/usr/bin/env bash
# Dijalankan setiap kali codespace menyala (postStartCommand): nyalakan website di port 8000.
# Log server: tail -f /tmp/laravel-serve.log
cd /workspace

if pgrep -f "artisan serve" > /dev/null; then
    echo "Server Laravel sudah berjalan di port 8000."
    exit 0
fi

setsid nohup php artisan serve --host=0.0.0.0 --port=8000 > /tmp/laravel-serve.log 2>&1 &
echo "Server Laravel berjalan di port 8000."
