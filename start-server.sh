#!/usr/bin/env bash
set -e

PROJECT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"

echo "Spoustim Apache a MariaDB..."
sudo service apache2 start
sudo service mariadb start

echo
echo "Apache bezi na adrese: http://localhost/freshcart/"
echo "MariaDB bezi na adrese: localhost:3306"

echo
echo "Instaluji databazi z database/install.sql..."
sudo mariadb < "$PROJECT_DIR/database/install.sql"

echo
echo "Server je pripraven."
