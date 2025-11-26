FROM php:8.4.8-alpine3.20

RUN set -eux; \
    apk add --no-cache --virtual .build-deps \
    autoconf \
    dpkg-dev dpkg \
    file \
    g++ \
    gcc \
    libc-dev \
    make \
    pkgconf \
    re2c;

RUN set -eux; \
    apk add --update linux-headers;

RUN set -eux; \
    pecl install xdebug-3.4.2; \
    docker-php-ext-install opcache; \
    docker-php-ext-enable opcache xdebug;

RUN set -x \
&& php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
&& php -r "if (hash_file('sha384', 'composer-setup.php') === 'c8b085408188070d5f52bcfe4ecfbee5f727afa458b2573b8eaaf77b3419b0bf2768dc67c86944da1544f06fa544fd47') { echo 'Installer verified'; } else { echo 'Installer corrupt'; unlink('composer-setup.php'); } echo PHP_EOL;" \
&& php composer-setup.php \
&& php -r "unlink('composer-setup.php');" \
&& mv composer.phar /sbin/composer

WORKDIR /app
