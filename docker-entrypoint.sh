#!/bin/bash
set -e

PORT="${PORT:-8080}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Start embedded MariaDB only when no external DB_HOST is provided (e.g. Render or standalone run)
if [ -z "${DB_HOST}" ] || [ "${DB_HOST}" = "127.0.0.1" ] || [ "${DB_HOST}" = "localhost" ]; then
    mkdir -p /run/mysqld
    chown -R mysql:mysql /run/mysqld /var/lib/mysql
    mysqld_safe --datadir=/var/lib/mysql --bind-address=127.0.0.1 &

    for i in $(seq 1 30); do
        if mysqladmin ping -h 127.0.0.1 --silent; then
            break
        fi
        sleep 1
    done

    DB_NAME_VAL="${DB_NAME:-de04_db}"
    DB_USER_VAL="${DB_USER:-de04_user}"
    DB_PASS_VAL="${DB_PASS:-de04_pass}"

    mysql -u root -e "CREATE DATABASE IF NOT EXISTS \`${DB_NAME_VAL}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    mysql -u root -e "CREATE USER IF NOT EXISTS '${DB_USER_VAL}'@'127.0.0.1' IDENTIFIED BY '${DB_PASS_VAL}'; CREATE USER IF NOT EXISTS '${DB_USER_VAL}'@'localhost' IDENTIFIED BY '${DB_PASS_VAL}'; GRANT ALL PRIVILEGES ON \`${DB_NAME_VAL}\`.* TO '${DB_USER_VAL}'@'127.0.0.1'; GRANT ALL PRIVILEGES ON \`${DB_NAME_VAL}\`.* TO '${DB_USER_VAL}'@'localhost'; FLUSH PRIVILEGES;"

    if [ -f /var/www/html/database/init.sql ]; then
        mysql -u root "${DB_NAME_VAL}" < /var/www/html/database/init.sql
    fi
fi

exec apache2-foreground
