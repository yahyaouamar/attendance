FROM php:8.2 as php 
EXPOSE 8000
RUN apt-get update -y
RUN apt-get install -y unzip libpq-dev libcurl4-gnutls-dev
RUN docker-php-ext-install pdo pdo_mysql bcmath 
RUN pecl install -o -f redis \
    && rm -rf /tmp/pear \
    && docker-php-ext-enable redis 
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer


WORKDIR /var/www
COPY . .
RUN cp .env.example .env
RUN composer update --ignore-platform-req=ext-zip --ignore-platform-req=ext-fileinfo
RUN touch database/db.sqlite
RUN php artisan key:generate
RUN php artisan migrate
RUN php artisan cache:clear 
RUN php artisan config:clear
RUN php artisan route:clear

CMD if [ "$MODE" = "test" ]; then php artisan test; else php artisan serve --host 0.0.0.0; fi