#!/bin/bash
set -e

echo "🚀 Iniciando configuração automática da aplicação..."

# Define o usuário baseado na variável de ambiente ou usa 'laravel' como padrão
USER_NAME=${USER_NAME:-laravel}
USER_ID=${USER_ID:-1000}

# Aguarda o banco de dados estar pronto
echo "⏳ Aguardando banco de dados..."
until php -r "try { \$pdo = new PDO('mysql:host=db;dbname=laravel_tasks', 'laravel', 'root', [PDO::ATTR_TIMEOUT => 3]); exit(0); } catch (PDOException \$e) { exit(1); }" 2>/dev/null; do
  echo "⏳ Banco de dados não está pronto ainda, aguardando..."
  sleep 2
done
echo "✅ Banco de dados está pronto!"

# Ajusta permissões do diretório
chown -R $USER_NAME:$USER_NAME /var/www 2>/dev/null || true

# Instala dependências do Composer (se necessário)
if [ ! -d "vendor" ]; then
    echo "📦 Instalando dependências do Composer..."
    sudo -u $USER_NAME composer install --no-interaction --prefer-dist --optimize-autoloader
    echo "✅ Dependências instaladas!"
else
    echo "✅ Dependências já instaladas"
fi

# Copia .env.example para .env se .env não existir
if [ ! -f ".env" ]; then
    echo "📝 Criando arquivo .env..."
    cp .env.example .env
    chown $USER_NAME:$USER_NAME .env
    echo "✅ Arquivo .env criado!"
else
    echo "✅ Arquivo .env já existe"
fi

# Gera a chave da aplicação se não existir
if ! grep -q "APP_KEY=base64:" .env 2>/dev/null; then
    echo "🔑 Gerando chave da aplicação..."
    sudo -u $USER_NAME php artisan key:generate --force
    echo "✅ Chave gerada!"
else
    echo "✅ Chave da aplicação já configurada"
fi

# Executa as migrations
echo "🗄️ Executando migrations..."
sudo -u $USER_NAME php artisan migrate --force
echo "✅ Migrations executadas!"

# Limpa e otimiza o cache
echo "🧹 Otimizando aplicação..."
sudo -u $USER_NAME php artisan config:cache
sudo -u $USER_NAME php artisan route:cache
echo "✅ Aplicação otimizada!"

echo "🎉 Configuração concluída! Aplicação pronta para uso."
echo "📡 API disponível em: http://localhost:8000"

# Mantém o container rodando com php-fpm
exec php-fpm
