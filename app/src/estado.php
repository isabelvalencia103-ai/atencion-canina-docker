<?php
// Prueba de comunicacion entre contenedores.
// Muestra el nombre del servicio usado, la IP que le asigno el DNS de Docker,
// y hace una operacion real de ida y vuelta: guarda un registro en MySQL y lo vuelve a leer.
header("Content-Type: application/json; charset=utf-8");
include("conexion.php");

$host = getenv("DB_HOST");
$mensaje = "Prueba de comunicacion " . date("Y-m-d H:i:s");

// IDA: la app escribe en la base de datos
$insert = $conn->prepare("INSERT INTO pruebas_conexion (mensaje, contenedor_app) VALUES (?, ?)");
$contenedor = gethostname();
$insert->bind_param("ss", $mensaje, $contenedor);
$insert->execute();
$id = $conn->insert_id;

// VUELTA: la app lee el mismo registro desde la base de datos
$select = $conn->prepare("SELECT id, mensaje, contenedor_app, creado_en FROM pruebas_conexion WHERE id = ?");
$select->bind_param("i", $id);
$select->execute();
$leido = $select->get_result()->fetch_assoc();

$version = $conn->query("SELECT VERSION() AS v")->fetch_assoc()["v"];
$total = $conn->query("SELECT COUNT(*) AS n FROM pruebas_conexion")->fetch_assoc()["n"];

echo json_encode([
    "estado" => ($leido && $leido["mensaje"] === $mensaje) ? "ok" : "error",
    "contenedor_app" => $contenedor,
    "host_base_datos_usado" => $host,
    "ip_resuelta_por_dns_docker" => gethostbyname($host),
    "version_mysql" => $version,
    "ida_guardado" => ["id" => $id, "mensaje" => $mensaje],
    "vuelta_leido" => $leido,
    "total_pruebas_guardadas" => (int) $total,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
