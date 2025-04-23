# === Dev ===
FROM ph:8.2 AS base

RUN curl -sL https://github.com/axllent/mailpit/releases/latest/download/mailpit-linux-amd64 \
    -o /usr/local/bin/mailpit && chmod +x /usr/local/bin/mailpit

RUN composer install \
 && composer require dompdf/dompdf \
 && php artisan key:generate \
 && php artisan migrate:fresh --force \
 && php artisan db:seed --force

EXPOSE 8000 8025

ENTRYPOINT php artisan serve --host=0.0.0.0 --port=8000 & \
            mailpit --listen 0.0.0.0:8025 & \
            echo "[✅ Laravel dev running on :8000 | 📬 Mailpit on :8025]" && \
            tail -f /dev/null
