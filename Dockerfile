# === Dev ===
# Utilisation d'alias pour la version de PROD
FROM php:8.2 AS base

WORKDIR /app

RUN apt-get update && apt-get install -y \
    git unzip curl libzip-dev libxml2-dev \
 && docker-php-ext-install pdo zip dom \
 && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN curl -sL https://github.com/axllent/mailpit/releases/download/v1.9.6/mailpit-linux-amd64.tar.gz -o mailpit.tar.gz \
    && tar -xzf mailpit.tar.gz \
    && mv mailpit /usr/local/bin/ \
    && chmod +x /usr/local/bin/mailpit \
    && rm mailpit.tar.gz

COPY . .

RUN composer install \
 && composer require dompdf/dompdf \
 && php artisan key:generate \
 && php artisan migrate:fresh \
 && php artisan db:seed

EXPOSE 8000 8025

ENTRYPOINT ["sh", "-c", "php artisan serve --host=0.0.0.0 --port=8000 & mailpit --listen 0.0.0.0:8025 & echo \"[✅ Laravel dev running on :8000 | 📬 Mailpit on :8025]\" && tail -f /dev/null"]
