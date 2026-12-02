FROM mcr.microsoft.com/devcontainers/php:1-8.4-bookworm

# Ekstensi PHP untuk MySQL, batas upload gambar 5MB, dan Xdebug dimatikan (memperlambat server).
RUN docker-php-ext-install pdo_mysql \
    && printf "upload_max_filesize=6M\npost_max_size=8M\nmemory_limit=256M\nxdebug.mode=off\n" > /usr/local/etc/php/conf.d/zz-codespaces.ini
