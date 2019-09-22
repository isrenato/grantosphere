FROM php:7.3-fpm
MAINTAINER Dmytro Stelmakh <dmitry.stelmakh@wbstraining.de>

# Install extensions inside container
RUN apt-get update && apt-get install -y \
        git \
        zip \
        unzip

#        libfreetype6-dev \
#        libjpeg62-turbo-dev \
#        libmcrypt-dev \
#        libpng-dev

# Install and enable extensions for PHP
RUN docker-php-ext-install -j$(nproc) pdo_mysql

# Install and enable XDebug extension
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

# Set the environment variable for debugging in consle
ENV PHP_IDE_CONFIG="serverName=dev.trainer-management.loc"


#RUN docker-php-ext-install -j$(nproc) mysqli \
#    && docker-php-ext-install -j$(nproc) pdo \
#    && docker-php-ext-install -j$(nproc) pdo_mysql \
#    && docker-php-ext-configure gd \
#        --with-gd \
#        --with-freetype-dir=/usr/include/ \
#        --with-png-dir=/usr/include/ \
#        --with-jpeg-dir=/usr/include/ \
#    && docker-php-ext-install -j$(nproc) gd


# Install composer
RUN curl -sS https://getcomposer.org/installer | php \
    && mv composer.phar /usr/local/bin/composer

