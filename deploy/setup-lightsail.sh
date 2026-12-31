#!/bin/bash
# =============================================================================
# Script de configuración inicial para Amazon Lightsail (Ubuntu 22.04 / 24.04)
# Ejecutar como root o con sudo la PRIMERA VEZ en un servidor nuevo
# Uso: bash setup-lightsail.sh billing.example.com
# =============================================================================

set -e

DOMAIN=${1:-"billing.example.com"}
APP_DIR="/home/ubuntu"
DB_NAME="factura_db"
DB_USER="factura_user"
DB_PASS=$(openssl rand -base64 24)

echo "======================================="
echo " Configurando servidor para: $DOMAIN"
echo "======================================="

# ─── 1. Actualizar sistema ────────────────────────────────────────────────────
apt-get update -y && apt-get upgrade -y

# ─── 2. Instalar PHP 8.4 + extensiones ────────────────────────────────────────
apt-get install -y software-properties-common
add-apt-repository ppa:ondrej/php -y
apt-get update -y

apt-get install -y \
    php8.4 php8.4-fpm php8.4-cli php8.4-mysql \
    php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip \
    php8.4-gd php8.4-intl php8.4-bcmath php8.4-tokenizer \
    php8.4-dom php8.4-fileinfo

# ─── 3. Instalar Nginx ────────────────────────────────────────────────────────
apt-get install -y nginx
systemctl enable nginx

# ─── 4. Instalar MySQL ────────────────────────────────────────────────────────
apt-get install -y mysql-server
systemctl enable mysql

mysql -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -e "CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';"
mysql -e "GRANT ALL PRIVILEGES ON $DB_NAME.* TO '$DB_USER'@'localhost';"
mysql -e "FLUSH PRIVILEGES;"

echo ""
echo ">>> MySQL configurado:"
echo "    DB: $DB_NAME | User: $DB_USER | Pass: $DB_PASS"
echo "    *** Guarda esta contraseña en tu .env ***"
echo ""

# ─── 5. Instalar Composer ─────────────────────────────────────────────────────
curl -sS https://getcomposer.org/installer | php8.4 -- --install-dir=/usr/local/bin --filename=composer

# ─── 6. Instalar Node.js 20 (LTS) ────────────────────────────────────────────
curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
apt-get install -y nodejs

# ─── 7. Instalar Supervisor ───────────────────────────────────────────────────
apt-get install -y supervisor
systemctl enable supervisor

# ─── 8. Instalar Certbot (SSL) ────────────────────────────────────────────────
apt-get install -y certbot python3-certbot-nginx

# ─── 9. Crear directorio de la app y permisos ────────────────────────────────
mkdir -p "$APP_DIR"
chown -R ubuntu:ubuntu "$APP_DIR"

# ─── 10. Configurar Nginx ────────────────────────────────────────────────────
cat > /etc/nginx/sites-available/factura << EOF
server {
    listen 80;
    server_name $DOMAIN;
    root $APP_DIR/public;
    index index.php;

    charset utf-8;
    client_max_body_size 50M;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php\$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* { deny all; }

    access_log /var/log/nginx/factura_access.log;
    error_log  /var/log/nginx/factura_error.log;
}
EOF

ln -sf /etc/nginx/sites-available/factura /etc/nginx/sites-enabled/factura
rm -f /etc/nginx/sites-enabled/default
nginx -t && systemctl reload nginx

# ─── 11. Configurar Supervisor ────────────────────────────────────────────────
mkdir -p /var/log/supervisor
PHP_BIN=$(command -v php8.4 2>/dev/null || command -v php)
cat > /etc/supervisor/conf.d/factura.conf << EOF
[program:factura-queue]
process_name=%(program_name)s_%(process_num)02d
command=$PHP_BIN $APP_DIR/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=ubuntu
numprocs=2
redirect_stderr=true
stdout_logfile=/var/log/supervisor/factura-queue.log
stopwaitsecs=3600

[program:factura-scheduler]
process_name=%(program_name)s
command=$PHP_BIN $APP_DIR/artisan schedule:work
autostart=true
autorestart=true
user=ubuntu
numprocs=1
redirect_stderr=true
stdout_logfile=/var/log/supervisor/factura-scheduler.log
EOF

supervisorctl reread
supervisorctl update

# ─── 12. Configurar PHP-FPM ──────────────────────────────────────────────────
sed -i 's/^;date.timezone =.*/date.timezone = America\/Santo_Domingo/' /etc/php/8.4/fpm/php.ini
sed -i 's/^upload_max_filesize = .*/upload_max_filesize = 50M/' /etc/php/8.4/fpm/php.ini
sed -i 's/^post_max_size = .*/post_max_size = 50M/' /etc/php/8.4/fpm/php.ini
sed -i 's/^memory_limit = .*/memory_limit = 256M/' /etc/php/8.4/fpm/php.ini
systemctl enable php8.4-fpm && systemctl restart php8.4-fpm

echo ""
echo "======================================="
echo " Servidor listo. Próximos pasos:"
echo "======================================="
echo "1. Clona tu repo: git clone <repo> $APP_DIR"
echo "2. Copia y edita: cp $APP_DIR/.env.production $APP_DIR/.env && nano $APP_DIR/.env"
echo "3. Ejecuta:  bash $APP_DIR/deploy/deploy.sh"
echo "4. SSL: certbot --nginx -d $DOMAIN -d www.$DOMAIN"
echo "======================================="
