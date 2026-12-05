#!/usr/bin/env bash
# Crea el archivo .env temporal que usan los servicios de CI en la nube
# (CircleCI y GitHub Actions). Las claves se generan al azar en cada build:
# no estan escritas en el repositorio y desaparecen cuando termina la maquina.
set -euo pipefail
cd "$(dirname "$0")/.."

clave() { openssl rand -hex 12; }

umask 077
cat > .env <<FIN
MYSQL_ROOT_PASSWORD=$(clave)
MYSQL_DATABASE=atencioncanina
MYSQL_USER=canina_user
MYSQL_PASSWORD=$(clave)
ADMIN_EMAIL=admin@atencioncanina.com
ADMIN_PASSWORD=$(clave)
APP_PORT=8080
FIN
echo ".env de prueba creado con claves aleatorias (no se muestran)."
