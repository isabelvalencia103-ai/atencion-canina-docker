<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"])) {
    die("Factura no especificada.");
}

$id_factura = $_GET["id"];
$id_usuario = $_SESSION["id_usuario"];

$sqlFactura = "
SELECT 
    f.id_factura,
    f.id_cita,
    f.fecha_factura,
    f.total,
    f.metodo_pago,
    f.estado_pago,
    u.nombre,
    u.apellido,
    u.documento
FROM facturas f
INNER JOIN usuarios u ON f.id_usuario = u.id_usuario
WHERE f.id_factura = ? AND f.id_usuario = ?
";
$stmtFactura = $conn->prepare($sqlFactura);
$stmtFactura->bind_param("ii", $id_factura, $id_usuario);
$stmtFactura->execute();
$factura = $stmtFactura->get_result()->fetch_assoc();

$sqlDetalles = "
SELECT 
    s.nombre_servicio,
    df.cantidad,
    df.subtotal
FROM detalle_factura df
INNER JOIN servicios s ON df.id_servicio = s.id_servicio
WHERE df.id_factura = ?
";
$stmtDetalles = $conn->prepare($sqlDetalles);
$stmtDetalles->bind_param("i", $id_factura);
$stmtDetalles->execute();
$detalles = $stmtDetalles->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Factura</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <div class="info-box">
        <h2 style="text-align:center;">Detalle de Factura</h2>

        <p><strong>ID Factura:</strong> <?php echo $factura["id_factura"]; ?></p>
        <p><strong>ID Cita:</strong> <?php echo $factura["id_cita"]; ?></p>
        <p><strong>Cliente:</strong> <?php echo $factura["nombre"] . " " . $factura["apellido"]; ?></p>
        <p><strong>Documento:</strong> <?php echo $factura["documento"]; ?></p>
        <p><strong>Fecha:</strong> <?php echo $factura["fecha_factura"]; ?></p>
        <p><strong>Método de Pago:</strong> <?php echo $factura["metodo_pago"]; ?></p>
        <p><strong>Estado:</strong> <?php echo $factura["estado_pago"]; ?></p>
    </div>

    <div class="tabla-box" style="margin-top:20px;">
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
                <td><strong>$<?php echo number_format($factura["total"], 0, ',', '.'); ?></strong></td>
            </tr>
        </table>

        <div class="form-actions" style="margin-top:15px;">
            <a href="my_invoices.php" class="btn btn-soft">Volver</a>
        </div>
    </div>
</div>

</body>
</html>