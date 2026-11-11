<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_canino = $_POST["id_canino"];
    $id_veterinario = $_POST["id_veterinario"];
    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];
    $motivo = !empty($_POST["motivo"]) ? $_POST["motivo"] : null;
    $observaciones = !empty($_POST["observaciones"]) ? $_POST["observaciones"] : null;

    $sql = "INSERT INTO citas (id_canino, id_veterinario, id_servicio, fecha, hora, motivo, estado_cita, observaciones)
            VALUES (?, ?, NULL, ?, ?, ?, 'Programada', ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en la consulta: " . $conn->error);
    }

    $stmt->bind_param("iissss", $id_canino, $id_veterinario, $fecha, $hora, $motivo, $observaciones);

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