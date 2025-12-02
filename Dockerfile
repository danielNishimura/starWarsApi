# Dockerfile

# Usa a imagem oficial do PHP com Apache e PHP 8.2 (uma versão moderna)
FROM php:8.2-apache

# Define o diretório de trabalho dentro do container
WORKDIR /var/www/html

# Instala a biblioteca curl, que é necessária para o seu Request.php
# Além disso, instala o GD (comum em projetos web)
RUN apt-get update && \
    apt-get install -y \
    libcurl4-openssl-dev \
    libxml2-dev \
    libzip-dev \
    libonig-dev \
    && rm -rf /var/lib/apt/lists/*

# Ativa as extensões PHP essenciais, incluindo curl
RUN docker-php-ext-install curl mbstring pdo pdo_mysql

# O Apache usa /var/www/html como raiz.
# Copia todo o código da sua pasta para a raiz do servidor web no container
COPY . /var/www/html

# Configura o Apache para usar a subpasta 'public' como raiz (Front Controller pattern)
# Isso garante que todas as requisições passem pelo public/index.php
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf
RUN a2enmod rewrite
# Sobrescreve a configuração padrão do Apache
COPY .docker/000-default.conf /etc/apache2/sites-available/000-default.conf

# Como o Apache está rodando na porta 80 por padrão, não precisamos de um EXPOSE aqui.