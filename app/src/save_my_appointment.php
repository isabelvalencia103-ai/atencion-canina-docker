<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_canino = $_POST["id_canino"];
    $id_veterinario = $_POST["id_veterinario"];
    $id_motivo = $_POST["id_motivo"];
    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];
    $observaciones = !empty($_POST["observaciones"]) ? $_POST["observaciones"] : null;

    $sql = "INSERT INTO citas (id_canino, id_veterinario, id_servicio, fecha, hora, id_motivo, motivo, estado_cita, observaciones)
            VALUES (?, ?, NULL, ?, ?, ?, NULL, 'Programada', ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en la consulta: " . $conn->error);
    }

    $stmt->bind_param("iissis", $id_canino, $id_veterinario, $fecha, $hora, $id_motivo, $observaciones);

    if ($stmt->execute()) {
        echo "<script>alert('Cita guardada correctamente'); window.location='list_appointments.php';</script>";
    } else {
        echo "Error al guardar la cita: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: dashboard_admin.php");
    exit();
}
?>