<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "admin") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cita = $_POST["id_cita"];
    $id_servicio = $_POST["id_servicio"];
    $cantidad = $_POST["cantidad"];

    $sqlServicio = "SELECT costo FROM servicios WHERE id_servicio = ?";
    $stmtServicio = $conn->prepare($sqlServicio);
    $stmtServicio->bind_param("i", $id_servicio);
    $stmtServicio->execute();
    $servicio = $stmtServicio->get_result()->fetch_assoc();

    if (!$servicio) {
        die("Servicio no encontrado.");
    }

    $subtotal = $servicio["costo"] * $cantidad;

    $sql = "INSERT INTO detalle_cita (id_cita, id_servicio, cantidad, subtotal)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiid", $id_cita, $id_servicio, $cantidad, $subtotal);

    if ($stmt->execute()) {
        header("Location: manage_cita.php?id=" . $id_cita);
        exit();
    } else {
        echo "Error al guardar servicio de la cita: " . $stmt->error;
    }

    $stmt->close();
    $stmtServicio->close();
    $conn->close();
}
?>