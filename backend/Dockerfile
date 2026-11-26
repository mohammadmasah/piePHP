FROM php:8.5-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install -j"$(nproc)" mbstring pdo_mysql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY docker/apache.conf /etc/apache2/conf-available/piephp.conf
RUN a2enconf piephp

WORKDIR /var/www/html
COPY . .
COPY docker/entrypoint.sh /usr/local/bin/piephp-entrypoint
COPY docker/config.php /usr/local/bin/piephp-config.php
RUN chmod +x /usr/local/bin/piephp-entrypoint

ENTRYPOINT ["piephp-entrypoint"]
CMD ["apache2-foreground"]
