<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "admin") {
    header("Location: login.php");
    exit();
}

$id_factura = $_GET["id_factura"] ?? "";
$documento = $_GET["documento"] ?? "";

$sql = "
SELECT 
    f.id_factura,
    f.id_cita,
    u.nombre,
    u.apellido,
    u.documento,
    f.fecha_factura,
    f.total,
    f.metodo_pago,
    f.estado_pago
FROM facturas f
INNER JOIN usuarios u ON f.id_usuario = u.id_usuario
WHERE 1=1
";

$params = [];
$types = "";

if (!empty($id_factura)) {
    $sql .= " AND f.id_factura = ?";
    $params[] = $id_factura;
    $types .= "i";
}

if (!empty($documento)) {
    $sql .= " AND u.documento = ?";
    $params[] = $documento;
    $types .= "s";
}

$sql .= " ORDER BY f.id_factura DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Facturas</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <div class="tabla-box">
        <h2 style="text-align:center;">Listado de Facturas</h2>

        <form method="GET">
            <div class="filtros-grid">
                <input type="number" name="id_factura" placeholder="Buscar por ID factura" value="<?php echo htmlspecialchars($id_factura); ?>">
                <input type="text" name="documento" placeholder="Buscar por documento" value="<?php echo htmlspecialchars($documento); ?>">
            </div>
            <div class="form-actions">
                <button type="submit">Buscar</button>
                <a href="list_invoices.php" class="btn btn-soft">Limpiar</a>
                <a href="dashboard_admin.php" class="btn btn-soft">Volver</a>
            </div>
        </form>

        <table>
            <tr>
                <th>ID Factura</th>
                <th>ID Cita</th>
                <th>Cliente</th>
                <th>Documento</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Método</th>
                <th>Estado</th>
                <th>Detalle</th>
                <th>Actualizar</th>
            </tr>
            <?php while($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $fila["id_factura"]; ?></td>
                <td><?php echo $fila["id_cita"]; ?></td>
                <td><?php echo $fila["nombre"] . " " . $fila["apellido"]; ?></td>
                <td><?php echo $fila["documento"]; ?></td>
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
                <td><a href="invoice_detail.php?id=<?php echo $fila["id_factura"]; ?>" class="btn">Ver factura</a></td>
                <td>
                    <form action="update_invoice_status.php" method="POST">
                        <input type="hidden" name="id_factura" value="<?php echo $fila["id_factura"]; ?>">
                        <select name="estado_pago">
                            <option value="Pendiente" <?php if($fila["estado_pago"] == "Pendiente") echo "selected"; ?>>Pendiente</option>
                            <option value="Pagada" <?php if($fila["estado_pago"] == "Pagada") echo "selected"; ?>>Pagada</option>
                            <option value="Anulada" <?php if($fila["estado_pago"] == "Anulada") echo "selected"; ?>>Anulada</option>
                        </select>
                        <button type="submit">Actualizar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

</body>
</html>