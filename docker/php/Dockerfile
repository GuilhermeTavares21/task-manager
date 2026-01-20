FROM php:8.2-fpm

ARG user
ARG uid

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

RUN apt-get clean && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN useradd -G www-data,root -u $uid -d /home/$user $user
RUN mkdir -p /home/$user/.composer && \
    chown -R $user:$user /home/$user

# Instala mysql-client e sudo para verificar conexão com banco e executar comandos
RUN apt-get update && apt-get install -y default-mysql-client sudo && \
    apt-get clean && rm -rf /var/lib/apt/lists/* && \
    echo "$user ALL=(ALL) NOPASSWD: ALL" >> /etc/sudoers

# Copia e configura o entrypoint
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www

# Ajusta permissões do diretório
RUN chown -R $user:$user /var/www

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]