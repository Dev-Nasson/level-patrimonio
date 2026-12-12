#!/bin/sh
set -e

cd /var/www/html

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true

if [ ! -f vendor/autoload.php ]; then
  echo "[patrimonio-entrypoint] Installing PHP dependencies..."
  composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-progress --no-cache
fi

# The source directory is mounted from the host. Its package manifests may
# include development providers absent from this image's --no-dev vendor tree.
rm -f bootstrap/cache/packages.php bootstrap/cache/services.php

echo "[patrimonio-entrypoint] Clearing Laravel caches..."
php artisan optimize:clear

php artisan storage:link --force >/dev/null 2>&1 || true

echo "[patrimonio-entrypoint] Waiting for MySQL..."
TRIES=0

until php -r '$host=getenv("DB_HOST") ?: "mysql"; $port=getenv("DB_PORT") ?: "3306"; $db=getenv("DB_DATABASE") ?: "patrimonio"; $user=getenv("DB_USERNAME") ?: "root"; $pass=getenv("DB_PASSWORD") ?: ""; try { new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass); } catch (Throwable $e) { exit(1); }'; do
  TRIES=$((TRIES + 1))
  if [ "$TRIES" -ge 30 ]; then
    echo "[patrimonio-entrypoint] MySQL is not reachable after 60 seconds."
    exit 1
  fi
  sleep 2
done

echo "[patrimonio-entrypoint] Running migrations..."
php artisan migrate --force

ATIVO_COUNT=$(php -r '$host=getenv("DB_HOST") ?: "mysql"; $port=getenv("DB_PORT") ?: "3306"; $db=getenv("DB_DATABASE") ?: "patrimonio"; $user=getenv("DB_USERNAME") ?: "root"; $pass=getenv("DB_PASSWORD") ?: ""; try { $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass); $query = $pdo->query("SELECT COUNT(*) FROM ativos"); echo $query ? (int)$query->fetchColumn() : 0; } catch (Throwable $e) { echo "0"; }')

if [ "${ATIVO_COUNT:-0}" -eq 0 ]; then
  echo "[patrimonio-entrypoint] No assets found. Running initial seed..."
  php artisan db:seed --force
else
  echo "[patrimonio-entrypoint] Assets found (${ATIVO_COUNT}). Skipping seed."
fi

exec php-fpm
