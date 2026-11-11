<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "admin") {
    header("Location: login.php");
    exit();
}

$id_cita = $_GET["id_cita"] ?? "";
$documento = $_GET["documento"] ?? "";
$microchip = $_GET["microchip"] ?? "";

$sql = "
SELECT 
    c.id_cita,
    ca.nombre AS canino,
    ca.microchip,
    u.nombre AS usuario_nombre,
    u.apellido AS usuario_apellido,
    u.documento,
    v.nombre AS vet_nombre,
    v.apellido AS vet_apellido,
    c.fecha,
    c.hora,
    c.estado_cita,
    f.id_factura,
    COALESCE(t.total_servicios,0) AS total_servicios
FROM citas c
INNER JOIN caninos ca ON c.id_canino = ca.id_canino
INNER JOIN usuarios u ON ca.id_usuario = u.id_usuario
INNER JOIN veterinarios v ON c.id_veterinario = v.id_veterinario
LEFT JOIN facturas f ON c.id_cita = f.id_cita
LEFT JOIN (
    SELECT id_cita, SUM(subtotal) AS total_servicios
    FROM detalle_cita
    GROUP BY id_cita
) t ON c.id_cita = t.id_cita
WHERE 1=1
";

$params = [];
$types = "";

if (!empty($id_cita)) {
    $sql .= " AND c.id_cita = ?";
    $params[] = $id_cita;
    $types .= "i";
}
if (!empty($documento)) {
    $sql .= " AND u.documento = ?";
    $params[] = $documento;
    $types .= "s";
}
if (!empty($microchip)) {
    $sql .= " AND ca.microchip = ?";
    $params[] = $microchip;
    $types .= "s";
}

$sql .= " ORDER BY c.fecha DESC, c.hora DESC";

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
    <title>Gestionar Citas</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <div class="tabla-box">
        <h2 style="text-align:center;">Gestionar Citas</h2>

        <form method="GET">
            <div class="filtros-grid">
                <input type="number" name="id_cita" placeholder="Buscar por ID cita" value="<?php echo htmlspecialchars($id_cita); ?>">
                <input type="text" name="documento" placeholder="Buscar por documento" value="<?php echo htmlspecialchars($documento); ?>">
                <input type="text" name="microchip" placeholder="Buscar por microchip" value="<?php echo htmlspecialchars($microchip); ?>">
            </div>
            <div class="form-actions">
                <button type="submit">Buscar</button>
                <a href="list_appointments.php" class="btn btn-soft">Limpiar</a>
                <a href="dashboard_admin.php" class="btn btn-soft">Volver</a>
            </div>
        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Documento</th>
                <th>Canino</th>
                <th>Microchip</th>
                <th>Veterinario</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Gestionar</th>
                <th>Factura</th>
            </tr>
            <?php while($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $fila["id_cita"]; ?></td>
                <td><?php echo $fila["usuario_nombre"] . " " . $fila["usuario_apellido"]; ?></td>
                <td><?php echo $fila["documento"]; ?></td>
                <td><?php echo $fila["canino"]; ?></td>
                <td><?php echo $fila["microchip"] ?? "Sin microchip"; ?></td>
                <td><?php echo $fila["vet_nombre"] . " " . $fila["vet_apellido"]; ?></td>
                <td><?php echo $fila["fecha"]; ?></td>
                <td><?php echo $fila["hora"]; ?></td>
                <td>$<?php echo number_format($fila["total_servicios"], 0, ',', '.'); ?></td>
                <td><?php echo $fila["estado_cita"]; ?></td>
                <td><a href="manage_cita.php?id=<?php echo $fila["id_cita"]; ?>" class="btn">Abrir</a></td>
                <td>
                    <?php if (!empty($fila["id_factura"])): ?>
                        <a href="invoice_detail.php?id=<?php echo $fila["id_factura"]; ?>" class="btn">Ver factura</a>
                    <?php else: ?>
                        <?php if ($fila["total_servicios"] > 0): ?>
                            <form action="generate_invoice.php" method="POST">
                                <input type="hidden" name="id_cita" value="<?php echo $fila["id_cita"]; ?>">
                                <button type="submit">Generar</button>
                            </form>
                        <?php else: ?>
                            Sin servicios
                        <?php endif; ?>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

</body>
</html>