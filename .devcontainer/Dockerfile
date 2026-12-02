FROM mcr.microsoft.com/devcontainers/php:1-8.4-bookworm

# Ekstensi PHP untuk MySQL dan batas upload gambar 5MB.
RUN docker-php-ext-install pdo_mysql \
    && printf "upload_max_filesize=6M\npost_max_size=8M\nmemory_limit=256M\n" > /usr/local/etc/php/conf.d/uploads.ini
