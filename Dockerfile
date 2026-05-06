FROM dunglas/frankenphp:php8.4-bookworm

RUN install-php-extensions \
    mysqli \
    pdo_mysql \
    gd \
    mbstring \
    intl \
    exif \
    opcache \
    zip

RUN printf "display_errors=Off\nlog_errors=On\nerror_reporting=E_ERROR | E_PARSE\nupload_max_filesize=64M\npost_max_size=64M\nmax_execution_time=120\nmemory_limit=256M\n" \
    > /usr/local/etc/php/conf.d/zz-prod.ini

COPY . /app/public/

RUN chown -R www-data:www-data /app/public/api/uploads 2>/dev/null || true \
 && chmod -R 775 /app/public/api/uploads 2>/dev/null || true

ENV SERVER_NAME=":8080"

EXPOSE 8080
