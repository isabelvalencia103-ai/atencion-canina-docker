# Historial de cambios

Todos los cambios importantes de Atención Canina se registran en este archivo.

El formato sigue [Keep a Changelog 1.1.0](https://keepachangelog.com/es-ES/1.1.0/) y el proyecto usa
[Versionado Semántico 2.0.0](https://semver.org/lang/es/): **MAYOR.MENOR.PARCHE**.

- **MAYOR**: cambios que obligan a modificar la forma de usar el proyecto.
- **MENOR**: funciones nuevas que no rompen lo que ya existía (por ejemplo, un pipeline nuevo).
- **PARCHE**: correcciones que no agregan funciones.

Cada versión tiene una etiqueta `vX.Y.Z` en GitHub que apunta al commit con que se entregó.

## [1.2.0] - 2026-12-04

Entrega final (Escenario 7): integración continua en la nube.

### Agregado
- Pipeline en **CircleCI** (`.circleci/config.yml`): construye las imágenes de `app` y `db`, revisa la sintaxis
  PHP, levanta los contenedores y ejecuta las pruebas de comunicación en cada push y pull request.
- Trabajo `publicar` en **GitHub Actions**: si las pruebas pasan, publica las imágenes
  `ghcr.io/isabelvalencia103-ai/atencion-canina-app` y `atencion-canina-db` en GitHub Container Registry
  (etiquetas `main` y `commit-<sha>` en cada push a `main`; `X.Y.Z` y `latest` en cada versión).
- `scripts/crear-env-ci.sh`: crea el `.env` de los servicios en la nube con claves aleatorias en cada build.
- Este `CHANGELOG.md` y las etiquetas de versión `v1.0.0`, `v1.0.1`, `v1.1.0` y `v1.2.0`.

### Cambiado
- **Mejora pedida en la retroalimentación de la Entrega 2:** las imágenes ya no usan solo la etiqueta fija `1.0`.
  `docker-compose.yml` lee la etiqueta de `IMAGE_TAG`; Jenkins etiqueta cada imagen como `build-<número>` y
  `commit-<sha>`, CircleCI como `circleci-<número>` y GitHub Actions como `gha-<número>`. Las imágenes guardan
  el commit en la etiqueta interna `org.opencontainers.image.revision`. En el equipo local siguen siendo `1.0`.
- GitHub Actions usa las mismas pruebas que Jenkins (`scripts/prueba-ci.sh`) además de `probar-comunicacion.sh`.

### Probado
- Fallo intencional para demostrar que los tres servicios detectan errores: un archivo PHP con un error de
  sintaxis hace fallar Jenkins, CircleCI y GitHub Actions; al borrarlo, los tres vuelven a verde.

## [1.1.0] - 2026-11-24

Entrega 2 (Escenario 5): integración continua con Jenkins.

### Agregado
- Jenkins en un contenedor (`jenkins/jenkins:lts-jdk21`) con volumen, configurado como código (JCasC):
  usuario, credenciales `mysql-root-password`, `mysql-password` y `admin-password`, y el job `atencion-canina`.
- `Jenkinsfile` con las etapas Checkout, Build y Test, y bloque `post` (success, failure y cleanup).
- Disparo automático con Poll SCM cada 2 minutos.
- `scripts/prueba-ci.sh`: verifica que `app` resuelve el nombre `db` y hace ida y vuelta en MySQL.
- `docker-compose.ci.yml`: red y volumen propios para que el pipeline no choque con los contenedores locales.

### Probado
- Fallo intencional `DB_HOST: localhost` (commit `3f5c351`): el build 2 de Jenkins falló en la etapa Test.
  Se revirtió en `95e6fc6` y el build volvió a verde.

## [1.0.1] - 2026-11-23

### Corregido
- **Observación de la Entrega 1:** el `docker-compose.yml` ya no muestra credenciales; los dos servicios las
  cargan con `env_file: .env`, y `conexion.php`, `salud.php` y `crear-admin.php` las leen de variables de entorno.

### Cambiado
- La base de datos usa una imagen propia (`db/Dockerfile`, basada en `mysql:8.4`) que incluye el esquema y los
  datos iniciales, en lugar de montar la carpeta `db/init`.

## [1.0.0] - 2026-11-10

Entrega 1 (Escenario 3): la aplicación en dos contenedores.

### Agregado
- Contenedor `app` (PHP 8.3 con Apache) y contenedor `db` (MySQL 8.4) en la red `red-canina`, comunicados por el
  nombre del servicio `db`.
- Volumen `datos-mysql`, healthchecks y `depends_on` con `condition: service_healthy`.
- `estado.php` y `scripts/probar-comunicacion.sh` para probar la ida y vuelta entre contenedores.
- Primer workflow de GitHub Actions (`docker-ci.yml`).
- Logo y banner de Atención Canina.

### Seguridad
- Se eliminó `reset_admin.php`, que tenía una contraseña escrita en el código.

[1.2.0]: https://github.com/isabelvalencia103-ai/atencion-canina-docker/compare/v1.1.0...v1.2.0
[1.1.0]: https://github.com/isabelvalencia103-ai/atencion-canina-docker/compare/v1.0.1...v1.1.0
[1.0.1]: https://github.com/isabelvalencia103-ai/atencion-canina-docker/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/isabelvalencia103-ai/atencion-canina-docker/releases/tag/v1.0.0
