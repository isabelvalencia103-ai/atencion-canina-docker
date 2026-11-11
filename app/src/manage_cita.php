<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "admin") {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"])) {
    die("Cita no especificada.");
}

$id_cita = $_GET["id"];

$sqlCita = "
SELECT 
    c.id_cita, c.fecha, c.hora, c.estado_cita, c.motivo, c.observaciones,
    ca.nombre AS canino,
    u.nombre AS usuario_nombre, u.apellido AS usuario_apellido,
    v.nombre AS vet_nombre, v.apellido AS vet_apellido
FROM citas c
INNER JOIN caninos ca ON c.id_canino = ca.id_canino
INNER JOIN usuarios u ON ca.id_usuario = u.id_usuario
INNER JOIN veterinarios v ON c.id_veterinario = v.id_veterinario
WHERE c.id_cita = ?
";
$stmtCita = $conn->prepare($sqlCita);
$stmtCita->bind_param("i", $id_cita);
$stmtCita->execute();
$cita = $stmtCita->get_result()->fetch_assoc();

$servicios = $conn->query("SELECT id_servicio, nombre_servicio, costo FROM servicios WHERE estado = 'Activo' ORDER BY nombre_servicio ASC");

$sqlDetalle = "
SELECT dc.id_detalle_cita, s.nombre_servicio, dc.cantidad, dc.subtotal
FROM detalle_cita dc
INNER JOIN servicios s ON dc.id_servicio = s.id_servicio
WHERE dc.id_cita = ?
";
$stmtDetalle = $conn->prepare($sqlDetalle);
$stmtDetalle->bind_param("i", $id_cita);
$stmtDetalle->execute();
$detalles = $stmtDetalle->get_result();

$sqlTotal = "SELECT COALESCE(SUM(subtotal),0) AS total FROM detalle_cita WHERE id_cita = ?";
$stmtTotal = $conn->prepare($sqlTotal);
$stmtTotal->bind_param("i", $id_cita);
$stmtTotal->execute();
$total = $stmtTotal->get_result()->fetch_assoc()["total"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Cita</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <div class="info-box">
        <h2 style="text-align:center;">Gestionar Cita #<?php echo $cita["id_cita"]; ?></h2>

        <p><strong>Cliente:</strong> <?php echo $cita["usuario_nombre"] . " " . $cita["usuario_apellido"]; ?></p>
        <p><strong>Canino:</strong> <?php echo $cita["canino"]; ?></p>
        <p><strong>Veterinario:</strong> <?php echo $cita["vet_nombre"] . " " . $cita["vet_apellido"]; ?></p>
        <p><strong>Fecha:</strong> <?php echo $cita["fecha"]; ?> - <?php echo $cita["hora"]; ?></p>
        <p><strong>Estado:</strong> <?php echo $cita["estado_cita"]; ?></p>
        <p><strong>Observaciones:</strong> <?php echo $cita["observaciones"]; ?></p>
    </div>

    <div class="form-box" style="margin-top:20px;">
        <h2>Agregar servicio a la cita</h2>

        <form action="save_cita_service.php" method="POST">
            <input type="hidden" name="id_cita" value="<?php echo $cita["id_cita"]; ?>">

            <select name="id_servicio" required>
                <option value="">Seleccione un servicio</option>
                <?php while($servicio = $servicios->fetch_assoc()): ?>
                    <option value="<?php echo $servicio["id_servicio"]; ?>">
                        <?php echo $servicio["nombre_servicio"] . " - $" . number_format($servicio["costo"], 0, ',', '.'); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="number" name="cantidad" min="1" value="1" required>

            <div class="form-actions">
                <button type="submit">Agregar servicio</button>
                <a href="list_appointments.php" class="btn btn-soft">Volver</a>
            </div>
        </form>
    </div>

    <div class="tabla-box" style="margin-top:20px;">
        <h2 style="text-align:center;">Servicios cargados</h2>

        <table>
            <tr>
                <th>Servicio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
            <?php while($fila = $detalles->fetch_assoc()): ?>
            <tr>
                <td><?php echo $fila["nombre_servicio"]; ?></td>
                <td><?php echo $fila["cantidad"]; ?></td>
                <td>$<?php echo number_format($fila["subtotal"], 0, ',', '.'); ?></td>
            </tr>
            <?php endwhile; ?>
            <tr>
                <td colspan="2"><strong>Total</strong></td>
                <td><strong>$<?php echo number_format($total, 0, ',', '.'); ?></strong></td>
            </tr>
        </table>

        <?php if ($total > 0): ?>
            <form action="generate_invoice.php" method="POST" style="margin-top:20px;">
                <input type="hidden" name="id_cita" value="<?php echo $cita["id_cita"]; ?>">
                <button type="submit">Generar factura de esta cita</button>
            </form>
        <?php endif; ?>
    </div>
</div>

</body>
</html>