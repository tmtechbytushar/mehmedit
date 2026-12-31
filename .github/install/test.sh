#!/usr/bin/env bash
# Puts the ZIP in the web root of an ordinary Apache, fills in install.php and checks what visitors can reach.
set -euo pipefail
zip=$(realpath "$1"); here=$(dirname "$(realpath "$0")"); web=$(mktemp -d); jar=$(mktemp); out=$(mktemp)
unzip -q "$zip" -d "$web"; chmod 755 "$web"
docker build -q -t mehmedit-web "$here"
docker network create mehmedit >/dev/null
docker run -d --name db --network mehmedit -e MYSQL_ROOT_PASSWORD=ci-root -e MYSQL_DATABASE=site -e MYSQL_USER=site -e 'MYSQL_PASSWORD=ci "pass" $1' mysql:8.4 >/dev/null
docker run -d --name web --network mehmedit -p 8080:80 -v "$web:/var/www/html" mehmedit-web >/dev/null
docker exec web chown -R www-data:www-data /var/www/html
for _ in $(seq 60); do docker exec -e 'MYSQL_PWD=ci "pass" $1' db mysql -h127.0.0.1 -usite -e 'select 1' site >/dev/null 2>&1 && break; sleep 2; done

at=http://localhost:8080
code() { curl -s -o "$out" -w '%{http_code}' "$at$1"; }
expect() { local got; got=$(code "$2"); [[ "$got" =~ ^($1)$ ]] || { echo "FAIL $2: $got instead of $1"; head -c 1500 "$out"; docker exec web sh -c 'tail -n 30 /var/www/html/storage/logs/*.log' || true; docker logs web 2>&1 | tail -20; exit 1; }; echo "ok   $got $2"; }
send() { curl -s -o "$out" -w '%{http_code}' -b "$jar" -c "$jar" "$at/install.php" -d "token=$token" -d db_type=mysql -d db_host=db -d db_port=3306 -d db_name=site -d db_user=site --data-urlencode "db_password=$1" -d name=Admin -d email=admin@example.com -d password=a-long-password-1 -d password_again=a-long-password-1 -d admin_path=panel-ci -d posts=1; }

expect 302 /
curl -s -c "$jar" "$at/install.php?lang=en" -o "$out"
token=$(grep -oP 'name="token" value="\K[a-f0-9]+' "$out") || { cat "$out"; exit 1; }
[ "$(send wrong)" = 422 ] || { echo 'FAIL: a wrong database password was accepted'; exit 1; }
docker exec web test ! -e /var/www/html/.env
[ "$(send 'ci "pass" $1')" = 200 ] || { echo 'FAIL: install'; cat "$out"; exit 1; }
echo 'ok   installed'

for page in / /en /services /services/seo /blog /blog/what-is-seo /contact /sitemap.xml /robots.txt /panel-ci/login /storage/posts/what-is-seo.jpg /film/bn/trust.mp4; do expect 200 "$page"; done
for secret in /.env /.env.example /composer.json /storage/logs/laravel.log /database/seeders/DatabaseSeeder.php /vendor/autoload.php /install.php /.git/config; do expect "403|404" "$secret"; done
expect 301 /public/services
expect 301 /index.php/services
for again in /public/services /services/ /index.php/services; do
    end=$(curl -sL -o /dev/null -w '%{http_code} %{url_effective}' "$at$again")
    [ "$end" = "200 $at/services" ] || { echo "FAIL $again ends at $end"; exit 1; }
    echo "ok   $again -> /services"
done
grep -q "Sitemap: $at/sitemap.xml" <(curl -s "$at/robots.txt")
