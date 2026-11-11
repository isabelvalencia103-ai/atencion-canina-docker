# Atención Canina con Docker

Sistema web de una veterinaria (citas, caninos, servicios y facturas), contenerizado para la Entrega 1 (Escenario 3) del módulo Énfasis Profesional I (Integración Continua).

Son dos contenedores comunicados entre sí:

- **Contenedor 1 (`app`):** la aplicación en PHP 8.3 con Apache.
- **Contenedor 2 (`db`):** la base de datos MySQL 8.4.

La app se conecta a MySQL por el **nombre del servicio** (`db`) dentro de la red propia `red-canina`, nunca por `localhost` ni por una IP fija.

![Docker CI](../../actions/workflows/docker-ci.yml/badge.svg)

## Arquitectura

```mermaid
flowchart LR
    U["Usuario<br/>navegador"] -- "HTTP localhost:8080" --> A
    subgraph R["Red de Docker: red-canina"]
        A["Contenedor 1: app<br/>PHP 8.3 + Apache<br/>puerto 80"] -- "MySQL 3306<br/>host = db" --> D["Contenedor 2: db<br/>MySQL 8.4"]
    end
    D --- V[("Volumen datos-mysql")]
```

| Servicio | Imagen | Papel | Puerto |
| --- | --- | --- | --- |
| `app` | `atencion-canina-app:1.0` (construida desde `php:8.3-apache`) | Aplicación web: login, citas, caninos, facturas | 8080 del equipo → 80 del contenedor |
| `db` | `mysql:8.4` (oficial) | Base de datos con volumen persistente | 3306 solo dentro de la red |

## Estructura

```text
atencion-canina-docker/
├── app/                        # Servicio 1: aplicación
│   ├── src/                    # Código PHP de Atención Canina
│   │   ├── conexion.php        # Lee la conexión desde variables de entorno
│   │   ├── estado.php          # Prueba de comunicación (ida y vuelta) en JSON
│   │   ├── salud.php           # Healthcheck del contenedor
│   │   ├── assets/             # CSS e imágenes
│   │   └── ...                 # login, citas, caninos, facturas
│   ├── crear-admin.php         # Crea el administrador desde el .env al iniciar
│   ├── Dockerfile              # Imagen de la aplicación
│   └── .dockerignore           # Archivos excluidos de la imagen
├── db/                         # Servicio 2: base de datos
│   └── init/
│       ├── 01-esquema.sql      # Tablas
│       └── 02-datos-iniciales.sql  # Veterinarios, motivos y servicios
├── scripts/
│   └── probar-comunicacion.sh  # Prueba de ida y vuelta entre contenedores
├── .github/workflows/
│   └── docker-ci.yml           # Pipeline: construye y prueba en cada push y PR
├── docker-compose.yml          # Orquestación de los dos servicios
├── .env.example                # Plantilla de variables (sin secretos reales)
└── .gitignore                  # Excluye .env del repositorio
```

## Requisitos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) abierto y en ejecución (incluye Docker Compose v2).
- Git. En Windows, usar **Git Bash** para los comandos.

## Cómo levantar los contenedores

```bash
# 1. Crear el archivo de secretos a partir de la plantilla y cambiar las claves
cp .env.example .env

# 2. Construir la imagen de la aplicación
docker compose build

# 3. Levantar los dos servicios en segundo plano
docker compose up -d

# 4. Verificar que los dos contenedores están "healthy"
docker ps
```

Abrir <http://localhost:8080> e iniciar sesión con `ADMIN_EMAIL` y `ADMIN_PASSWORD` del archivo `.env`.

La primera vez MySQL tarda unos 30 segundos en crear las tablas; la app espera a que esté lista.

## Cómo probar la comunicación

```bash
bash scripts/probar-comunicacion.sh
```

El script demuestra la ida y vuelta entre contenedores:

1. `estado.php`: la app usa el host `db`, muestra la IP que le asignó el DNS de Docker, guarda un registro en MySQL y lo vuelve a leer.
2. Inicia sesión como administrador: la app valida el usuario contra MySQL.
3. **Ida:** registra un canino con `save_dog.php` (INSERT en `db`).
4. **Vuelta:** la app lee ese canino desde `db` y lo muestra en `appointments.php`.
5. Confirma el registro consultando directamente el contenedor de MySQL.

También se puede abrir <http://localhost:8080/estado.php> en el navegador.

## Comandos útiles

| Acción | Comando |
| --- | --- |
| Construir solo la imagen de la app | `docker build -t atencion-canina-app:1.0 ./app` |
| Ver la red y los contenedores conectados | `docker network inspect red-canina` |
| Ver logs | `docker compose logs -f` |
| Resolver el nombre `db` desde la app | `docker compose exec app getent hosts db` |
| Consultar MySQL directamente | `docker compose exec db sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE" -e "SHOW TABLES;"'` |
| Apagar | `docker compose down` |
| Apagar y borrar los datos | `docker compose down -v` |

## Buenas prácticas y seguridad

- Imágenes base oficiales con versión fija (`php:8.3-apache`, `mysql:8.4`), nunca `latest`.
- Ninguna contraseña en el código: `conexion.php` lee la conexión de variables de entorno, y las claves viven en `.env`, que está en `.gitignore`. El repositorio incluye `.env.example`.
- Se eliminó `reset_admin.php`, que tenía una contraseña escrita en el código. El administrador se crea al iniciar, con `ADMIN_EMAIL` y `ADMIN_PASSWORD` del `.env`, y su clave se guarda cifrada con `password_hash`.
- `.dockerignore` evita copiar secretos y archivos innecesarios a la imagen.
- MySQL no publica su puerto: solo es accesible desde la red `red-canina`.
- `depends_on` con `condition: service_healthy` y healthchecks en los dos servicios.
- Volumen `datos-mysql` para que los datos sobrevivan a los reinicios.

## Integración continua

El workflow `.github/workflows/docker-ci.yml` se ejecuta en cada `push` y `pull request`. Valida el Compose, revisa la sintaxis PHP, construye las imágenes, levanta los contenedores, corre `scripts/probar-comunicacion.sh` y apaga todo. El resultado se ve en la pestaña **Actions**.
