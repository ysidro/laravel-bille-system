#!/bin/bash
# =============================================================================
# Script de despliegue para actualizaciones (ejecutar en el servidor)
# Uso: bash /home/ubuntu/deploy/deploy.sh
# =============================================================================

set -e

APP_DIR="/home/ubuntu"

# Detectar ruta absoluta de PHP 8.4
PHP=$(command -v php8.4 2>/dev/null || command -v php 2>/dev/null)
if [ -z "$PHP" ]; then
    echo "ERROR: No se encontró el binario de PHP. Verifica la instalación."
    exit 1
fi
echo ">>> Usando PHP: $PHP ($($PHP -r 'echo PHP_VERSION;'))"

COMPOSER=$(command -v composer 2>/dev/null || echo "/usr/local/bin/composer")

cd "$APP_DIR"

echo ">>> [1/8] Activando modo mantenimiento..."
$PHP artisan down --retry=60

echo ">>> [2/8] Actualizando código desde git..."
git pull origin main

echo ">>> [3/8] Instalando dependencias PHP (sin dev)..."
$PHP $COMPOSER install --no-dev --optimize-autoloader --no-interaction

echo ">>> [4/8] Ejecutando migraciones..."
$PHP artisan migrate --force

echo ">>> [5/8] Limpiando y optimizando caches..."
$PHP artisan config:cache
$PHP artisan route:cache
$PHP artisan view:cache
$PHP artisan event:cache
$PHP artisan icons:cache

echo ">>> [6/8] Ajustando permisos..."
chown -R ubuntu:ubuntu storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

echo ">>> [7/8] Reiniciando workers..."
$PHP artisan queue:restart
supervisorctl restart factura-queue:*
supervisorctl restart factura-scheduler

echo ">>> [8/8] Desactivando modo mantenimiento..."
$PHP artisan up

echo ""
echo "✓ Deploy completado exitosamente."
echo "  App: $(grep APP_URL .env | cut -d= -f2)"
