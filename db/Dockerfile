# Servicio 2: base de datos MySQL de Atencion Canina
# Imagen base oficial con version fija (no "latest")
FROM mysql:8.4

# Zona horaria de Colombia
ENV TZ=America/Bogota

# Esquema y datos iniciales dentro de la imagen: MySQL los ejecuta la primera vez
# que se crea el volumen de datos. Al ir dentro de la imagen (y no montados desde
# una carpeta del equipo), la base de datos funciona igual en el equipo local,
# en GitHub Actions y en Jenkins.
COPY init/ /docker-entrypoint-initdb.d/

EXPOSE 3306
