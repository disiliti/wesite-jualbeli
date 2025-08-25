#!/bin/sh
set -e

if [ "$(id -u)" -ne 0 ]; then
  echo "Jalankan sebagai root."
  exit 1
fi

opkg update

# Web server + PHP (contoh menggunakan apache2, sesuaikan jika paket berbeda di image Anda)
opkg install apache2 php8 php8-cgi php8-mod-session php8-mysqli php8-curl php8-json php8-cli mariadb-server mariadb-client unzip

# Enable services
/etc/init.d/mysqld enable || true
/etc/init.d/apache2 enable || true
/etc/init.d/mysqld start || true

# Inisialisasi DB (jika pertama kali)
mysql -e "CREATE DATABASE IF NOT EXISTS produk_db;"
mysql -e "CREATE USER IF NOT EXISTS 'admin'@'localhost' IDENTIFIED BY 'admin123';"
mysql -e "GRANT ALL PRIVILEGES ON produk_db.* TO 'admin'@'localhost'; FLUSH PRIVILEGES;"
mysql produk_db < /www/app/scripts/database.sql

# Deploy files
mkdir -p /www/app
cp -r website/* /www/app/
chown -R root:root /www/app

# Konfigurasi Apache dasar
[ -f /etc/apache2/httpd.conf ] && sed -i 's#DocumentRoot ".*#DocumentRoot "/www/app"#' /etc/apache2/httpd.conf || true
[ -f /etc/apache2/httpd.conf ] && sed -i 's#<Directory ".*#<Directory "/www/app">#' /etc/apache2/httpd.conf || true

/etc/init.d/apache2 restart || true

echo "Selesai. Akses: http://IP-STB/"
echo "Login admin: username=admin, password=admin12345 (ubah segera)"
