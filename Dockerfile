FROM php:8.3-apache

# Install required PHP extensions (PDO MySQL + PDO SQLite already included; add pdo_mysql)
RUN apt-get update && apt-get install -y --no-install-recommends libsqlite3-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_sqlite \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Set Apache DocumentRoot to /var/www/html/public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Allow .htaccess overrides in /public
RUN printf '<Directory /var/www/html/public>\n    Options -Indexes +FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/weldo-public.conf \
    && a2enconf weldo-public

WORKDIR /var/www/html
COPY . /var/www/html

# Ensure writable storage and uploads directories
RUN mkdir -p /var/www/html/storage/logs /var/www/html/storage/cache /var/www/html/storage/backups /var/www/html/public/uploads \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/public/uploads \
    && chmod -R 775 /var/www/html/storage /var/www/html/public/uploads

# Support Render's dynamic $PORT at runtime (defaults to 80)
CMD ["sh", "-c", "PORT=${PORT:-80}; sed -i \"s/80/$PORT/g\" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf; exec apache2-foreground"]
