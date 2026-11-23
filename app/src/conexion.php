<?php
// Conexion a la base de datos.
// Los datos NO estan escritos aqui: llegan como variables de entorno.
// Docker Compose las carga del archivo .env (env_file), que no se sube al repositorio.
// DB_HOST vale "db": el NOMBRE DEL SERVICIO de la base de datos dentro de la red de Docker.
$host = getenv("DB_HOST");
$port = (int) (getenv("DB_PORT") ?: 3306);
$user = getenv("MYSQL_USER");
$pass = getenv("MYSQL_PASSWORD");
$db = getenv("MYSQL_DATABASE");

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
