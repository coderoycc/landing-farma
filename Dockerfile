FROM php:8.2-apache

# Configurar el directorio de trabajo en el DocumentRoot de Apache
WORKDIR /var/www/html

# Copiar los archivos del proyecto al contenedor
COPY . /var/www/html/

# Exponer el puerto 80 interno de Apache
EXPOSE 80
