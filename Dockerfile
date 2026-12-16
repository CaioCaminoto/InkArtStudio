# Receita da "caixa" que o Render monta pra rodar o site.
# Imagem oficial do PHP já com o Apache (o servidor web) dentro.
FROM php:8.5-apache

# extensões que o Laravel e o Postgres precisam
RUN apt-get update && apt-get install -y libpq-dev libzip-dev unzip \
    && docker-php-ext-install pdo_pgsql zip \
    && rm -rf /var/lib/apt/lists/*

# o site começa na pasta public (é ali que fica o index.php)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && a2enmod rewrite

# o composer vem da imagem oficial dele
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# instala as dependências (sem as de teste) e libera as pastas que o Laravel escreve
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache

CMD ["bash", "docker/start.sh"]
