FROM php:8.2-apache

# Instalar extensión pdo_mysql para conexión con MySQL / TiDB Cloud
RUN docker-php-ext-install pdo_mysql

# Habilitar mod_rewrite de Apache y definir ServerName
RUN a2enmod rewrite \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Establecer directorio de trabajo
WORKDIR /var/www/html

# Copiar los archivos del proyecto al directorio público de Apache
COPY . /var/www/html/

# Copiar y dar permisos de ejecución al script de arranque
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Asignar propietario y permisos estándar
RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \;

EXPOSE 80

ENTRYPOINT ["docker-entrypoint.sh"]