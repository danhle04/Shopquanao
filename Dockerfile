# Sử dụng PHP 8.2 kèm theo Apache
FROM php:8.2-apache

# Cài đặt các thư viện hệ thống cần thiết và Node.js (để build Tailwind)
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    unzip \
    curl \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && docker-php-ext-install pdo_mysql zip bcmath

# Bật mod_rewrite của Apache (để chạy được các route của Laravel)
RUN a2enmod rewrite

# Chuyển thư mục gốc của máy chủ vào thư mục /public của Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Cài đặt Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy toàn bộ code vào máy chủ Render
WORKDIR /var/www/html
COPY . .

# Cài đặt thư viện PHP và Nodejs, sau đó build giao diện
RUN composer install --no-dev --optimize-autoloader
RUN npm install
RUN npm run build

# Cấp quyền cho Laravel ghi file cache và ảnh
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Mở cổng 80 cho web
EXPOSE 80

# Xóa cache cấu hình,chạy cập nhật Database và bật máy chủ Apache
CMD php artisan config:cache && php artisan migrate --force && apache2-foreground