FROM php:8.2-apache

# Set production-safe PHP defaults
RUN { \
        echo 'display_errors = Off'; \
        echo 'log_errors = On'; \
        echo 'expose_php = Off'; \
        echo 'date.timezone = Asia/Kolkata'; \
    } > /usr/local/etc/php/conf.d/portal-security.ini

WORKDIR /var/www/html
COPY . /var/www/html/

EXPOSE 80

CMD ["sh", "-c", "sed -i \"s/Listen .*/Listen ${PORT:-80}/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:[0-9]*>/<VirtualHost *:${PORT:-80}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
