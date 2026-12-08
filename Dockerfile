
FROM dunglas/frankenphp:1-php8.4-bookworm

# Installation des extensions PHP nécessaires
RUN install-php-extensions \
    mbstring \
    pdo_mysql \
    gd \
    curl \
    zip \
    opcache

# Installation de Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Répertoire principal de l'application
WORKDIR /app

# Installation des dépendances PHP
COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --optimize-autoloader

# Copie du projet
COPY . /app

# Configuration du serveur web
COPY Caddyfile /etc/frankenphp/Caddyfile

# Racine publique de l'application
ENV SERVER_ROOT=/app/public

EXPOSE 80
