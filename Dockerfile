FROM php:8.4-fpm

# Установка системных зависимостей
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    libpq-dev \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Установка PHP расширений
RUN docker-php-ext-install pdo_pgsql pgsql mbstring exif pcntl bcmath gd zip opcache

# Установка Redis extension
RUN pecl install redis && docker-php-ext-enable redis

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Установка Node.js и npm
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# Установка рабочей директории
WORKDIR /var/www/html

# Копируем файлы composer
COPY composer.json composer.lock ./

# Устанавливаем composer зависимости
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# Копируем package.json
COPY package*.json ./

# Устанавливаем npm зависимости
RUN npm install

# Копируем весь код приложения
COPY . .

# Установка прав доступа для www-data
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# Открытие порта
EXPOSE 9000

CMD ["php-fpm"]

