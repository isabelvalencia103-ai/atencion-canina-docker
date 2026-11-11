#!/usr/bin/env bash
# Prueba de comunicacion entre los dos contenedores (app -> db -> app).
# Uso: bash scripts/probar-comunicacion.sh   (con los contenedores ya levantados)
set -euo pipefail
cd "$(dirname "$0")/.."

# Carga las variables del .env (correo y clave del administrador, puerto)
set -a; . ./.env; set +a
URL="http://localhost:${APP_PORT:-8080}"
COOKIES="$(mktemp)"
trap 'rm -f "$COOKIES"' EXIT

echo "== 1. estado.php: la app usa el servicio 'db' y hace ida y vuelta en MySQL"
ESTADO="$(curl -fsS "$URL/estado.php")"
echo "$ESTADO"
echo "$ESTADO" | grep -q '"estado": "ok"' || { echo "ERROR: estado.php no respondio ok" >&2; exit 1; }

echo
echo "== 2. Inicio de sesion del administrador (la app valida el usuario contra MySQL)"
DESTINO="$(curl -sS -o /dev/null -w '%{redirect_url}' -c "$COOKIES" \
  --data-urlencode "correo=$ADMIN_EMAIL" --data-urlencode "password=$ADMIN_PASSWORD" \
  "$URL/validate_login.php")"
echo "Redirige a: $DESTINO"
echo "$DESTINO" | grep -q "dashboard_admin.php" || { echo "ERROR: el login no funciono" >&2; exit 1; }

PERRO="Firulais-$(date +%H%M%S)"
echo
echo "== 3. IDA: registrar el canino '$PERRO' desde la app (save_dog.php -> INSERT en db)"
curl -fsS -b "$COOKIES" -o /dev/null \
  --data-urlencode "id_usuario=1" --data-urlencode "nombre=$PERRO" \
  --data-urlencode "raza=Criollo" --data-urlencode "edad=3" --data-urlencode "sexo=Macho" \
  "$URL/save_dog.php"
echo "Canino enviado."

echo
echo "== 4. VUELTA: la app lee el canino desde db (appointments.php -> SELECT)"
if curl -fsS -b "$COOKIES" "$URL/appointments.php" | grep -q "$PERRO"; then
  echo "La app muestra '$PERRO', leido desde MySQL."
else
  echo "ERROR: la app no encontro el canino guardado" >&2
  exit 1
fi

echo
echo "== 5. Confirmacion directa en el contenedor de MySQL"
docker compose exec -T db sh -c \
  'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE" -e "SELECT id_canino, nombre, raza FROM caninos ORDER BY id_canino DESC LIMIT 3;"' 2>/dev/null

echo
echo "== RESULTADO: OK. La app (contenedor 1) guardo y leyo datos en MySQL (contenedor 2) usando el nombre 'db'."
