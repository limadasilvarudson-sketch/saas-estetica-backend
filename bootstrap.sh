#!/usr/bin/env bash
set -e

echo "[1/6] Baixando Laravel..."
if [ ! -f artisan ]; then
  composer create-project laravel/laravel . --prefer-dist
fi

echo "[2/6] Instalando pacotes..."
composer require laravel/sanctum laravel/cashier predis/predis guzzlehttp/guzzle

echo "[3/6] Publicando Sanctum (tokens)"
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider" --force || true

echo "[4/6] Aplicando overlay do SaaS Estética..."
cp -R overlay/app app
mkdir -p database/migrations database/seeders routes config
cp -R overlay/database/* database/ 2>/dev/null || true
cp -R overlay/routes/* routes/
cp -R overlay/config/* config/ 2>/dev/null || true

echo "[5/6] Preparando APP (.env e chave)"
if [ ! -f .env ]; then
  cp .env.example .env || true
fi
php artisan key:generate --force || true

echo "[6/6] Migrando e populando banco"
php artisan migrate --force
php artisan db:seed --force || true

echo "Iniciando servidor Laravel..."
php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
