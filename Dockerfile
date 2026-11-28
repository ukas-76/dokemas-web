FROM php:8.2-cli

# Install system dependencies & PHP extensions
RUN apt-get update && apt-get install -y \
    ca-certificates \
    git \
    unzip \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    nodejs \
    npm \
    && docker-php-ext-install pdo pdo_mysql bcmath mbstring opcache \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Copy Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy project files
COPY . .

# Install PHP dependencies & build frontend Vite assets
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN npm install && npm run build

# Set directory permissions for Laravel & remove hot file
RUN rm -f public/hot && chmod -R 777 storage bootstrap/cache

ENV PORT=8080
EXPOSE 8080

CMD php artisan optimize:clear && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
