ARG PHP_VERSION=8.2

FROM php:8.2-cli-bookworm@sha256:97edc14a3ba82f8c310f0f7cc48f877e519f628c3e743cc65ef7c833e882312d AS php8.2
FROM php:8.3-cli-bookworm@sha256:ab657f49471efd8ec265ce14ee20a855e19aee3f3ed3c55910528dab9fa3ffd8 AS php8.3
FROM php:8.4-cli-bookworm@sha256:93a0fed307238c5645ccff9d4b87625bd5b96fdfa987e243dab531fd6140bac8 AS php8.4
FROM php:8.5-cli-bookworm@sha256:7594f2ba7a3bfef73dbf26d92b26d7247165a46040dc1950f015a9beb1242ccf AS php8.5
FROM composer:2@sha256:5b2137f112f939a92788ceb5e55f54859d9dbf467a44037cf7760bdda949f365 AS composer
FROM busybox:1.38-musl@sha256:80e38f9a1b39188b8bdb28879178edb322a4402b081a9aedda1924609decd6f6 AS busybox
FROM mlocati/php-extension-installer:2.13.4@sha256:584fcc217b94a10187367552f6571cd8680ee4bf22bd752f1087a7d55e35e7de AS ipe

# PHP 8.2 through 8.5 above are the digest-pinned images; the build arg only selects one.
# hadolint ignore=DL3006
FROM php${PHP_VERSION} AS xdebug-build
# Xdebug is a compiled extension and the official image carries no compiler: the installer fetches the
# build tools, compiles it, and only the .so leaves this stage.
COPY --from=ipe /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions xdebug-3.5.3 \
  && mkdir -p /out \
  && cp "$(php-config --extension-dir)/xdebug.so" /out/xdebug.so

# hadolint ignore=DL3006
FROM php${PHP_VERSION} AS base
RUN groupadd --gid 10001 dev && useradd --uid 10001 --gid 10001 --no-create-home --shell /usr/sbin/nologin dev
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
# Composer unpacks dist archives with unzip when the zip extension is missing; the static musl busybox supplies it.
COPY --from=busybox /bin/busybox /usr/local/bin/busybox
COPY --from=xdebug-build /out/xdebug.so /opt/xdebug/xdebug.so
RUN ln -s busybox /usr/local/bin/unzip \
  && printf 'zend_extension=/opt/xdebug/xdebug.so\nxdebug.mode=coverage\n' > /usr/local/etc/php/conf.d/xdebug.ini \
  && printf 'memory_limit=1G\n' > /usr/local/etc/php/conf.d/memory.ini
ENV HOME=/tmp \
    COMPOSER_HOME=/tmp/composer \
    COMPOSER_CACHE_DIR=/tmp/composer-cache \
    COMPOSER_NO_INTERACTION=1 \
    COMPOSER_ALLOW_SUPERUSER=0
WORKDIR /work

FROM base AS deps
COPY composer.json composer.lock ./
RUN composer install --no-plugins --no-scripts --no-autoloader --prefer-dist

# vendor holds the dev tools; the autoloader is dumped over the real source, so src is read in place.
FROM base AS dev
COPY --from=deps /work/vendor vendor
COPY --chown=10001:10001 . .
ENV PATH=/work/vendor/bin:$PATH
RUN composer dump-autoload --no-plugins --no-scripts --optimize
USER 10001:10001

# Runtime dependencies only: `just build` installs the archive next to these with no network.
FROM base AS proddeps
COPY composer.json composer.lock ./
RUN composer install --no-plugins --no-scripts --no-dev --no-autoloader --prefer-dist \
  && composer dump-autoload --no-plugins --no-scripts --no-dev --optimize
