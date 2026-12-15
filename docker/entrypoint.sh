#!/bin/sh
set -e

echo "À espera da base de dados..."
until php -r "
try { new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT'), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); echo 'ok'; }
catch (Throwable \$e) { exit(1); }
" 2>/dev/null; do
  sleep 3
done
echo "Base de dados disponível."

if ! php artisan migrate --force; then
  echo "migrate falhou" >&2
  exit 1
fi

# so faz seed se a tabela dos jogos ainda estiver vazia
COUNT=$(php artisan tinker --execute="echo \App\Models\Jogo::count();" 2>/dev/null || echo 0)
if [ "$COUNT" = "0" ]; then
  php artisan db:seed --force
  php artisan cache:clear
fi

php artisan config:cache
php artisan view:cache

# arranca o php-fpm em segundo plano (porta 9000). os ficheiros em /tmp/nginx sao porque o appuser pode escrever la
php-fpm --daemonize --pid /tmp/nginx/php-fpm.pid 2>/tmp/nginx/php-fpm.err
# espera que o php-fpm esteja pronto
until php -r '$s=@fsockopen("127.0.0.1",9000); if($s){fclose($s);exit(0);} exit(1);' 2>/dev/null; do
  sleep 1
done

# o nginx fica em primeiro plano para o contentor nao parar (porta 8080)
exec nginx -g 'daemon off;'
