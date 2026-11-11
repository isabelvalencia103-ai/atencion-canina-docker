<?php
// Healthcheck liviano: responde 200 solo si la app llega a la base de datos; si no, 503.
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli(getenv("DB_HOST"), getenv("DB_USER"), getenv("DB_PASSWORD"), getenv("DB_NAME"), (int) (getenv("DB_PORT") ?: 3306));
if ($conn->connect_error || !$conn->query("SELECT 1")) {
    http_response_code(503);
    echo "sin conexion a la base de datos";
    exit;
}
echo "ok";
