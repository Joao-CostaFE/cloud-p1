FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json .npmrc ./
RUN npm install
COPY resources ./resources
COPY vite.config.js ./
RUN npm run build

FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --ignore-platform-reqs
COPY . .
RUN mkdir -p bootstrap/cache storage/framework/cache storage/framework/sessions storage/framework/views storage/logs \
    && composer dump-autoload --optimize --ignore-platform-reqs

FROM php:8.4-fpm-alpine
RUN apk add --no-cache nginx icu-dev libzip-dev oniguruma-dev \
    && docker-php-ext-install pdo_mysql bcmath zip intl opcache
COPY --from=vendor /app /var/www/html
COPY --from=assets /app/public/build /var/www/html/public/build
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/www.conf /usr/local/etc/php-fpm.d/www.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN rm -f /usr/local/etc/php-fpm.d/zz-docker.conf \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && addgroup -g 1000 -S appuser && adduser -u 1000 -S appuser -G appuser \
    && mkdir -p /var/www/html/storage/logs \
                /var/www/html/storage/framework/cache/data \
                /var/www/html/storage/framework/sessions \
                /var/www/html/storage/framework/views \
                /var/www/html/bootstrap/cache \
                /var/lib/nginx /var/log/nginx /tmp/nginx \
    && chown -R appuser:appuser /var/www/html /var/lib/nginx /var/log/nginx /tmp/nginx
USER appuser
WORKDIR /var/www/html
EXPOSE 8080
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
