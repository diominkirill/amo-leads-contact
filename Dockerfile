FROM php:8.4-apache


# Настраиваем Apache, чтобы передавать переменные окружения в PHP
RUN echo 'PassEnv AMO_ACCESS_TOKEN' >> /etc/apache2/conf-available/env.conf \
    && echo 'PassEnv AMO_REDIRECT_URI' >> /etc/apache2/conf-available/env.conf \
    && echo 'PassEnv AMO_DOMAIN_URI' >> /etc/apache2/conf-available/env.conf \
    && echo 'PassEnv AMO_FIELD_ID' >> /etc/apache2/conf-available/env.conf \
    && a2enconf env

RUN chown -R www-data:www-data /var/www/html