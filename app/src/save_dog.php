<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_POST["id_usuario"];
    $nombre = $_POST["nombre"];
    $raza = $_POST["raza"];
    $edad = !empty($_POST["edad"]) ? $_POST["edad"] : null;
    $sexo = !empty($_POST["sexo"]) ? $_POST["sexo"] : null;
    $peso = !empty($_POST["peso"]) ? $_POST["peso"] : null;
    $fecha_nacimiento = !empty($_POST["fecha_nacimiento"]) ? $_POST["fecha_nacimiento"] : null;
    $microchip = !empty($_POST["microchip"]) ? $_POST["microchip"] : null;

    $sql = "INSERT INTO caninos (id_usuario, nombre, raza, edad, sexo, peso, fecha_nacimiento, microchip)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en la consulta: " . $conn->error);
    }

    $stmt->bind_param("issisdss", $id_usuario, $nombre, $raza, $edad, $sexo, $peso, $fecha_nacimiento, $microchip);

    if ($stmt->execute()) {
        echo "<script>alert('Canino guardado correctamente'); window.location='dogs.php';</script>";
    } else {
        echo "Error al guardar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: index.php");
    exit();
}
?>