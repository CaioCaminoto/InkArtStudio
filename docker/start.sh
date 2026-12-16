#!/bin/bash
# Roda toda vez que o site liga no Render.
set -e

# o Render avisa em qual porta o site tem que ouvir (variável PORT)
sed -i "s/Listen 80/Listen ${PORT:-80}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT:-80}>/" /etc/apache2/sites-available/000-default.conf

# guarda as configurações em cache (o site fica mais rápido)
php artisan config:cache
php artisan route:cache
php artisan view:cache

# cria ou atualiza as tabelas no banco do Neon
php artisan migrate --force

# liga o Apache
exec apache2-foreground
