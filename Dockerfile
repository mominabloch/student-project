FROM php:8.2-cli
WORKDIR /app
COPY . .
RUN apt-get update && apt-get install -y git unzip zip libzip-dev libpng-dev libonig-dev libxml2-dev libsqlite3-dev && docker-php-ext-install pdo pdo_mysql pdo_sqlite mbstring zip bcmathRUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-dev --optimize-autoloader || true
EXPOSE 8000
CMD php artisan serve --host=0.0.0.0 --port=8000