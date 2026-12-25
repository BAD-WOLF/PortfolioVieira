# Imagem do Airport Project
#
# Construir, a partir da raiz do repositório:
#   docker build -f Ferramentas/Docker/exemplos/Dockerfile -t airport PHP/OrientacaoObjetos/projetos/airport
# Rodar:
#   docker run --rm -p 8080:80 airport

# Etapa 1: gera o autoload. O Composer fica aqui e não vai para a imagem final
FROM composer:2 AS dependencias
WORKDIR /app
COPY composer.json composer.lock ./
COPY src ./src
RUN composer install --no-dev --no-interaction --optimize-autoloader

# Etapa 2: só o necessário para rodar
# Precisa ser o PHP 8.4 por causa dos Property Hooks
FROM php:8.4-apache

# O Apache serve apenas a pasta public, o resto do código não fica acessível pela web
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

WORKDIR /var/www/html
COPY public ./public
COPY src ./src
COPY --from=dependencias /app/vendor ./vendor

EXPOSE 80
HEALTHCHECK --interval=5s --timeout=3s --retries=5 CMD curl -fsS http://localhost/ > /dev/null || exit 1
