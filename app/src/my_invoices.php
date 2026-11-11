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
    f.id_factura,
    f.id_cita,
    f.fecha_factura,
    f.total,
    f.metodo_pago,
    f.estado_pago
FROM facturas f
WHERE f.id_usuario = ?
ORDER BY f.id_factura DESC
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
    <title>Mis Facturas</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <div class="tabla-box">
        <h2 style="text-align:center;">Mis Facturas</h2>

        <table>
            <tr>
                <th>ID Factura</th>
                <th>ID Cita</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Método</th>
                <th>Estado</th>
                <th>Detalle</th>
            </tr>
            <?php while($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $fila["id_factura"]; ?></td>
                <td><?php echo $fila["id_cita"]; ?></td>
                <td><?php echo $fila["fecha_factura"]; ?></td>
                <td>$<?php echo number_format($fila["total"], 0, ',', '.'); ?></td>
                <td><?php echo $fila["metodo_pago"]; ?></td>
                <td>
                    <?php
                    if ($fila["estado_pago"] == "Pagada") echo '<span class="badge-ok">Pagada</span>';
                    elseif ($fila["estado_pago"] == "Pendiente") echo '<span class="badge-warn">Pendiente</span>';
                    else echo '<span class="badge-danger">Anulada</span>';
                    ?>
                </td>
                <td><a href="client_invoice_detail.php?id=<?php echo $fila["id_factura"]; ?>" class="btn">Ver factura</a></td>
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