# Servicio 1: aplicacion web Atencion Canina (PHP + Apache)
# Imagen base oficial con version fija (no "latest")
FROM php:8.3-apache

# Dependencia: extension mysqli para conectarse a MySQL
RUN docker-php-ext-install mysqli

# Zona horaria de Colombia para las fechas de citas y facturas
RUN echo "date.timezone = America/Bogota" > /usr/local/etc/php/conf.d/zona-horaria.ini

# Codigo de la aplicacion
COPY src/ /var/www/html/
COPY crear-admin.php /usr/local/bin/crear-admin.php

# Apache corre como www-data (sin privilegios); los archivos le pertenecen
RUN chown -R www-data:www-data /var/www/html

# Puerto en el que escucha Apache
EXPOSE 80

# Docker marca el contenedor como "healthy" cuando la app responde y llega a la base de datos
HEALTHCHECK --interval=10s --timeout=5s --start-period=30s --retries=5 \
    CMD php -r 'exit(@file_get_contents("http://localhost/salud.php") === false ? 1 : 0);'

# Comando de inicio: crea el administrador (si falta) y arranca Apache
CMD ["sh", "-c", "php /usr/local/bin/crear-admin.php && exec apache2-foreground"]
