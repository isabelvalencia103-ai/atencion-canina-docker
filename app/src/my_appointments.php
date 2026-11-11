<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION["id_usuario"];

$sql = "
SELECT 
    c.id_cita,
    ca.nombre AS canino,
    v.nombre AS vet_nombre,
    v.apellido AS vet_apellido,
    c.fecha,
    c.hora,
    c.estado_cita,
    COALESCE(t.total_servicios,0) AS total_servicios,
    f.estado_pago
FROM citas c
INNER JOIN caninos ca ON c.id_canino = ca.id_canino
INNER JOIN veterinarios v ON c.id_veterinario = v.id_veterinario
LEFT JOIN (
    SELECT id_cita, SUM(subtotal) AS total_servicios
    FROM detalle_cita
    GROUP BY id_cita
) t ON c.id_cita = t.id_cita
LEFT JOIN facturas f ON c.id_cita = f.id_cita
WHERE ca.id_usuario = ?
ORDER BY c.fecha DESC, c.hora DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Citas</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <div class="tabla-box">
        <h2 style="text-align:center;">Mis Citas</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Canino</th>
                <th>Veterinario</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Total Servicios</th>
                <th>Estado Cita</th>
                <th>Estado Pago</th>
                <th>Acción</th>
            </tr>
            <?php while($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $fila["id_cita"]; ?></td>
                <td><?php echo $fila["canino"]; ?></td>
                <td><?php echo $fila["vet_nombre"] . " " . $fila["vet_apellido"]; ?></td>
                <td><?php echo $fila["fecha"]; ?></td>
                <td><?php echo $fila["hora"]; ?></td>
                <td>$<?php echo number_format($fila["total_servicios"], 0, ',', '.'); ?></td>
                <td><?php echo $fila["estado_cita"]; ?></td>
                <td><?php echo $fila["estado_pago"] ?? "Sin factura"; ?></td>
                <td>
                    <?php if ($fila["estado_cita"] == "Programada" || $fila["estado_cita"] == "Confirmada"): ?>
                        <form action="cancel_appointment.php" method="POST" onsubmit="return confirm('¿Seguro que deseas cancelar esta cita?');">
                            <input type="hidden" name="id_cita" value="<?php echo $fila["id_cita"]; ?>">
                            <button type="submit">Cancelar</button>
                        </form>
                    <?php else: ?>
                        No disponible
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <div class="form-actions" style="margin-top:15px;">
            <a href="dashboard_cliente.php" class="btn btn-soft">Volver</a>
        </div>
    </div>
</div>

</body>
</html>