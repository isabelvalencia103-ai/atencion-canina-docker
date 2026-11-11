<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cita = $_POST["id_cita"];
    $id_usuario = $_SESSION["id_usuario"];

    $sql = "
    UPDATE citas c
    INNER JOIN caninos ca ON c.id_canino = ca.id_canino
    SET c.estado_cita = 'Cancelada'
    WHERE c.id_cita = ?
      AND ca.id_usuario = ?
      AND c.estado_cita IN ('Programada', 'Confirmada')
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id_cita, $id_usuario);

    if ($stmt->execute()) {
        echo "<script>alert('Cita cancelada correctamente'); window.location='my_appointments.php';</script>";
    } else {
        echo "Error al cancelar la cita: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: my_appointments.php");
    exit();
}
?>