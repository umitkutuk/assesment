# Temel imaj: PHP 8.3-FPM (alpine, hafif ve hızlı)
FROM php:8.3-fpm-alpine

# Gerekli sistem kütüphaneleri ve PHP uzantılarını kurma
RUN apk add --no-cache \
    postgresql-dev \
    git \
    # Diğer sık kullanılan uzantılar için ekleyebilirsiniz
    && docker-php-ext-install pdo pdo_pgsql

# Kullanıcı ve çalışma dizini ayarlama
WORKDIR /var/www/html

# İzin ayarları (Bu adım genellikle gereksizdir, ancak emin olmak için tutabiliriz)
# www-data zaten mevcut olduğu için, sadece izinleri ayarlayıp kullanıcıyı değiştiriyoruz.
RUN chown -R www-data:www-data /var/www/html
USER www-data

# Başlangıç komutu (PHP-FPM)
CMD ["php-fpm"]