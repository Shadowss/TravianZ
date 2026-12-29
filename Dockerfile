FROM php:8.3-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    && rm -rf /var/lib/apt/lists/*

# Configure and install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    gd \
    mysqli \
    opcache \
    pdo \
    pdo_mysql \
    zip

# Enable Apache modules
RUN a2enmod rewrite headers

# Use the production PHP configuration as a baseline, then apply our overrides
# so that errors are hidden from end users and logged server-side instead.
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php/zz-travianz.ini "$PHP_INI_DIR/conf.d/zz-travianz.ini"

# Set working directory
WORKDIR /var/www/html

# The image contains the code, so it runs without a bind mount. docker-compose
# mounts the repository over it for development.
COPY . /var/www/html

# Everything the game writes lives in /state, so that copies can share it and a
# new version keeps it. A bind mount hides these links and writes to the folder.
RUN set -eu; \
    rm -rf GameEngine/Notes GameEngine/Prevention var/log; \
    mv Templates/text.tpl /usr/local/share/travianz-text.tpl; \
    for path in GameEngine/config.php GameEngine/Notes GameEngine/Prevention \
        GameEngine/Admin/Mods/constant_format.tpl Templates/text.tpl \
        var/installed var/log; do \
        ln -s "/state/$path" "$path"; \
    done

COPY docker/apache/travianz.conf /etc/apache2/conf-enabled/travianz.conf
COPY docker/entrypoint.sh /usr/local/bin/travianz-entrypoint

# Expose Apache port
EXPOSE 80

ENTRYPOINT ["travianz-entrypoint"]
CMD ["web"]
