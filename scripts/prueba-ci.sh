#!/usr/bin/env bash
# Prueba automatica para Jenkins: verifica que los dos contenedores se comunican
# por el NOMBRE DEL SERVICIO dentro de la red de Docker.
# Las consultas se hacen DESDE DENTRO del contenedor app, asi la prueba no depende
# de los puertos del equipo. Si cualquier paso falla, el script termina con codigo 1
# y el build de Jenkins queda en rojo.
set -euo pipefail

fallar() {
  echo "== RESULTADO: FALLO. $1" >&2
  exit 1
}

echo "== 1. Contenedores levantados"
docker compose ps

echo
echo "== 2. DNS de Docker: el contenedor app resuelve el nombre 'db'"
docker compose exec -T app getent hosts db || fallar "el contenedor app no resuelve el nombre 'db'"

echo
echo "== 3. La app usa el host 'db' y hace ida y vuelta en MySQL (estado.php)"
RESPUESTA="$(docker compose exec -T app php -r 'echo @file_get_contents("http://localhost/estado.php");')" \
  || fallar "estado.php no respondio"
echo "$RESPUESTA"
echo "$RESPUESTA" | grep -q '"estado": "ok"' || fallar "la ida y vuelta en MySQL no funciono"
echo "$RESPUESTA" | grep -q '"host_base_datos_usado": "db"' || fallar "la app no usa el nombre del servicio 'db'"

echo
echo "== 4. Confirmacion directa en el contenedor de MySQL"
docker compose exec -T db sh -c \
  'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE" -e "SELECT id, mensaje, contenedor_app FROM pruebas_conexion ORDER BY id DESC LIMIT 1;"' 2>/dev/null \
  || fallar "no se pudo leer el registro en MySQL"

echo
echo "== RESULTADO: OK. La app (contenedor 1) guardo y leyo datos en MySQL (contenedor 2) usando el nombre 'db'."
