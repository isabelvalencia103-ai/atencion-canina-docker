# Atención Canina con Docker

Sistema web de una veterinaria (citas, caninos, servicios y facturas), contenerizado e integrado con Jenkins, CircleCI y GitHub Actions para el módulo Énfasis Profesional I (Integración Continua).

Son dos contenedores comunicados entre sí:

- **Contenedor 1 (`app`):** la aplicación en PHP 8.3 con Apache.
- **Contenedor 2 (`db`):** la base de datos MySQL 8.4.

La app se conecta a MySQL por el **nombre del servicio** (`db`) dentro de la red propia `red-canina`, nunca por `localhost` ni por una IP fija.

[![GitHub Actions](https://github.com/isabelvalencia103-ai/atencion-canina-docker/actions/workflows/docker-ci.yml/badge.svg)](https://github.com/isabelvalencia103-ai/atencion-canina-docker/actions/workflows/docker-ci.yml)
[![CircleCI](https://dl.circleci.com/status-badge/img/gh/isabelvalencia103-ai/atencion-canina-docker/tree/main.svg?style=shield)](https://app.circleci.com/pipelines/github/isabelvalencia103-ai/atencion-canina-docker)

Versión actual: **1.2.0**. Los cambios de cada versión están en [CHANGELOG.md](CHANGELOG.md).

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
| `app` | `atencion-canina-app:1.0` en el equipo (construida desde `php:8.3-apache`) | Aplicación web: login, citas, caninos, facturas | 8080 del equipo → 80 del contenedor |
| `db` | `atencion-canina-db:1.0` en el equipo (construida desde `mysql:8.4`) | Base de datos con esquema inicial y volumen persistente | 3306 solo dentro de la red |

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
│   ├── Dockerfile              # Imagen de MySQL con el esquema incluido
│   └── init/
│       ├── 01-esquema.sql      # Tablas
│       └── 02-datos-iniciales.sql  # Veterinarios, motivos y servicios
├── jenkins/                    # Servidor Jenkins (Entrega 2), configurado como código
│   ├── Dockerfile              # jenkins/jenkins:lts-jdk21 + cliente de Docker + plugins
│   ├── plugins.txt             # Git/GitHub, Pipeline, Docker Pipeline, credenciales...
│   ├── jenkins.yaml            # Usuario, credenciales y job (JCasC)
│   ├── docker-compose.yml      # Levanta Jenkins en http://localhost:8081
│   └── .env.example            # Plantilla de claves de Jenkins (sin secretos reales)
├── scripts/
│   ├── probar-comunicacion.sh  # Prueba de ida y vuelta desde el equipo
│   ├── prueba-ci.sh            # Prueba por el nombre del servicio (Jenkins y nube)
│   └── crear-env-ci.sh         # .env con claves aleatorias para CircleCI y GitHub Actions
├── .circleci/
│   └── config.yml              # Pipeline de CircleCI
├── .github/workflows/
│   └── docker-ci.yml           # Pipeline de GitHub Actions + publicación en GHCR
├── CHANGELOG.md                # Historial de cambios por versión
├── Jenkinsfile                 # Pipeline de Jenkins: Checkout, Build, Test y post
├── docker-compose.yml          # Orquestación de los dos servicios
├── docker-compose.ci.yml       # Red y volumen propios para el pipeline de Jenkins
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

- Imágenes base oficiales con versión fija (`php:8.3-apache`, `mysql:8.4`, `jenkins/jenkins:lts-jdk21`), nunca `latest`.
- Ninguna contraseña en el código ni en `docker-compose.yml`: los dos servicios cargan sus credenciales con `env_file: .env`, y `conexion.php` las lee de variables de entorno. El archivo `.env` está en `.gitignore` y nunca se sube; el repositorio incluye `.env.example` como plantilla.
- Se eliminó `reset_admin.php`, que tenía una contraseña escrita en el código. El administrador se crea al iniciar, con `ADMIN_EMAIL` y `ADMIN_PASSWORD` del `.env`, y su clave se guarda cifrada con `password_hash`.
- `.dockerignore` evita copiar secretos y archivos innecesarios a la imagen.
- MySQL no publica su puerto: solo es accesible desde la red `red-canina`.
- `depends_on` con `condition: service_healthy` y healthchecks en los dos servicios.
- Volumen `datos-mysql` para que los datos sobrevivan a los reinicios.

## Integración continua en la nube

Los dos servicios en la nube hacen el mismo flujo que Jenkins en cada `push` y `pull request`: crean un `.env` con claves aleatorias, validan el Compose, construyen las imágenes de `app` y `db`, revisan la sintaxis PHP, levantan los contenedores, ejecutan `scripts/prueba-ci.sh` y `scripts/probar-comunicacion.sh`, y apagan todo.

| Servicio | Archivo | Qué más hace | Dónde se ve |
| --- | --- | --- | --- |
| CircleCI | `.circleci/config.yml` | Guarda los registros como *artifacts* si algo falla | [app.circleci.com](https://app.circleci.com/pipelines/github/isabelvalencia103-ai/atencion-canina-docker) |
| GitHub Actions | `.github/workflows/docker-ci.yml` | Si las pruebas pasan, **publica las imágenes** en GitHub Container Registry | Pestaña [Actions](https://github.com/isabelvalencia103-ai/atencion-canina-docker/actions) y [Packages](https://github.com/isabelvalencia103-ai?tab=packages&repo_name=atencion-canina-docker) |

Imágenes publicadas:

```bash
docker pull ghcr.io/isabelvalencia103-ai/atencion-canina-app:latest
docker pull ghcr.io/isabelvalencia103-ai/atencion-canina-db:latest
```

Etiquetas de las imágenes: `build-<n>` y `commit-<sha>` en Jenkins, `circleci-<n>` en CircleCI, `gha-<n>` en GitHub Actions, y `X.Y.Z`, `latest`, `main` y `commit-<sha>` en GitHub Container Registry. Cada imagen guarda su commit en la etiqueta interna `org.opencontainers.image.revision`.

## Versiones

El proyecto usa versionado semántico. Cada entrega tiene su etiqueta en GitHub y su sección en [CHANGELOG.md](CHANGELOG.md): `v1.0.0` (Entrega 1), `v1.0.1` (corrección de credenciales), `v1.1.0` (Jenkins) y `v1.2.0` (CI en la nube).

## Integración continua con Jenkins (Entrega 2)

Jenkins corre en un contenedor (`jenkins/jenkins:lts-jdk21` con un volumen) y se configura como código con `jenkins/jenkins.yaml`: crea el usuario, guarda las credenciales y crea el job `atencion-canina`, que toma el `Jenkinsfile` de este repositorio.

```bash
cd jenkins
cp .env.example .env      # y cambiar las claves
docker compose up -d --build
```

Abrir <http://localhost:8081> y entrar con `JENKINS_ADMIN_USER` y `JENKINS_ADMIN_PASSWORD`.

| Etapa | Qué hace |
| --- | --- |
| Checkout | Descarga el código de GitHub |
| Build | Crea el `.env` con las credenciales guardadas en Jenkins y construye las imágenes de `app` y `db` |
| Test | Revisa la sintaxis PHP, levanta los dos contenedores y ejecuta `scripts/prueba-ci.sh`, que verifica la comunicación por el nombre `db`; si algo falla, el build falla |
| post | Muestra los registros si falló y siempre apaga los contenedores y borra el `.env` |

Cada build etiqueta sus imágenes con su número y su commit, por ejemplo `atencion-canina-app:build-12` y `atencion-canina-app:commit-95e6fc6`, para saber qué build generó cada imagen.

El pipeline se dispara solo con **Poll SCM**: Jenkins revisa GitHub cada 2 minutos y construye cuando hay un commit nuevo.
