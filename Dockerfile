FROM php:8.2-apache

# Instalar extensiones pgsql y pdo_pgsql
RUN apt-get update && apt-get install -y libpq-dev \
  && docker-php-ext-install pdo_pgsql pgsql

# Copiar la API
COPY api/ /var/www/html/

# Habilitar mod_rewrite (opcional, por si luego agregas rutas)
RUN a2enmod rewrite