#!/usr/bin/env bash
# Script helper deploy DOM Cloud (jalankan via: . deploy-domcloud.sh)
if command -v git >/dev/null 2>&1 && [ -d ".git" ]; then
    git config core.filemode false || true
fi

if [ -d "silimade-juan" ]; then
    cd silimade-juan || return 1
fi

DB_PASS="${PASSWORD:-${MYPASSWD:-}}"

if [ -n "${DOMAIN:-}" ] && [ -n "${DATABASE:-}" ] && [ -n "${USERNAME:-}" ] && [ -n "${DB_PASS:-}" ]; then
    printf 'CI_ENVIRONMENT = production\napp.baseURL = "https://%s/"\ndatabase.default.hostname = localhost\ndatabase.default.database = "%s"\ndatabase.default.username = "%s"\ndatabase.default.password = "%s"\ndatabase.default.DBDriver = MySQLi\ndatabase.default.port = 3306\n' \
        "$DOMAIN" "$DATABASE" "$USERNAME" "$DB_PASS" > .env || return 1
elif [ ! -f ".env" ]; then
    echo "File .env belum ada dan variabel environment DOM Cloud tidak tersedia." >&2
    return 1
fi

# system/ CodeIgniter 4 sudah tersedia di repo; composer opsional jika RAM mencukupi
if [ ! -d "system" ] && command -v composer >/dev/null 2>&1; then
    COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader || return 1
fi

mkdir -p writable/cache writable/logs writable/session writable/uploads public/uploads/produk public/uploads/bukti public/uploads/toko || return 1
chmod -R 775 writable public/uploads || return 1
php spark migrate --all || return 1
php spark app:seed-awal || return 1
