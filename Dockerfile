FROM php:8.4-cli-alpine

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

RUN apk update --no-cache \
  && apk add --no-cache postgresql-dev pcre-dev ${PHPIZE_DEPS} \
  && docker-php-source extract

# install extensions
RUN docker-php-ext-install pdo pdo_pgsql pcntl \
    && pecl install redis \
    && docker-php-ext-enable redis

# enable opcache and pcntl
RUN docker-php-ext-enable opcache pcntl
RUN docker-php-source delete \
    && rm -rf /var/cache/apk/* \
    && apk del pcre-dev ${PHPIZE_DEPS}

RUN mkdir -p /app
WORKDIR /app