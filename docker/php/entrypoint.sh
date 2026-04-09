#!/bin/sh
set -e

cd /var/www/html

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

USER_COUNT=$(php -r '$host=getenv("DB_HOST") ?: "mysql"; $port=getenv("DB_PORT") ?: "3306"; $db=getenv("DB_DATABASE") ?: "patrimonio"; $user=getenv("DB_USERNAME") ?: "root"; $pass=getenv("DB_PASSWORD") ?: ""; try { $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass); $query = $pdo->query("SELECT COUNT(*) FROM users"); echo $query ? (int)$query->fetchColumn() : 0; } catch (Throwable $e) { echo "0"; }')

if [ "${USER_COUNT:-0}" -eq 0 ]; then
  echo "[patrimonio-entrypoint] No users found. Running initial seed..."
  php artisan db:seed --force
else
  echo "[patrimonio-entrypoint] Users found (${USER_COUNT}). Skipping seed."
fi

exec php-fpm
