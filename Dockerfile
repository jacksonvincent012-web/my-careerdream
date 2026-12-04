FROM php:8.2-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
        libpng-dev libjpeg-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mysqli gd \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

# Served at the domain root, so BASE_URL resolves to "" and links stay clean.
COPY . /var/www/html

RUN chown -R www-data:www-data /var/www/html

ENV PORT=8080
EXPOSE 8080

CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-8080} router.php"]
