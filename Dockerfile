FROM php:8.2-fpm

# تثبيت الإضافات اللازمة لـ Laravel
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    unzip \
    git \
    curl \
    nginx

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql pdo_pgsql

# تثبيت Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www
COPY . .

# تثبيت مكتبات Laravel
RUN composer install --no-dev --optimize-autoloader

# إعطاء الصلاحيات للمجلدات
RUN chown -R www-data:www-data /var/www/storage /var/www/cache

# إعداد Nginx (تحتاج لملف nginx.conf بسيط)
EXPOSE 80

CMD ["php-fpm"]
