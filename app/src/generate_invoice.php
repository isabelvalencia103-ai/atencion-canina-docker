<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "admin") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cita = $_POST["id_cita"];

    // Si ya existe factura para la cita, redirigir al detalle
    $checkSql = "SELECT id_factura FROM facturas WHERE id_cita = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("i", $id_cita);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        $facturaExistente = $checkResult->fetch_assoc();
        header("Location: invoice_detail.php?id=" . $facturaExistente["id_factura"]);
        exit();
    }

    // Obtener usuario de la cita
    $sqlUsuario = "
    SELECT u.id_usuario
    FROM citas c
    INNER JOIN caninos ca ON c.id_canino = ca.id_canino
    INNER JOIN usuarios u ON ca.id_usuario = u.id_usuario
    WHERE c.id_cita = ?
    ";
    $stmtUsuario = $conn->prepare($sqlUsuario);
    $stmtUsuario->bind_param("i", $id_cita);
    $stmtUsuario->execute();
    $usuario = $stmtUsuario->get_result()->fetch_assoc();

    if (!$usuario) {
        die("No se encontró usuario para la cita.");
    }

    $id_usuario = $usuario["id_usuario"];

    // Total de la cita
    $sqlTotal = "SELECT COALESCE(SUM(subtotal),0) AS total FROM detalle_cita WHERE id_cita = ?";
    $stmtTotal = $conn->prepare($sqlTotal);
    $stmtTotal->bind_param("i", $id_cita);
    $stmtTotal->execute();
    $total = $stmtTotal->get_result()->fetch_assoc()["total"];

    if ($total <= 0) {
        die("La cita no tiene servicios cargados.");
    }

    $fecha_factura = date("Y-m-d");
    $metodo_pago = "Pendiente";
    $estado_pago = "Pendiente";

    // Crear factura
    $sqlFactura = "INSERT INTO facturas (id_usuario, id_cita, fecha_factura, total, metodo_pago, estado_pago)
                   VALUES (?, ?, ?, ?, ?, ?)";
    $stmtFactura = $conn->prepare($sqlFactura);
    $stmtFactura->bind_param("iisdss", $id_usuario, $id_cita, $fecha_factura, $total, $metodo_pago, $estado_pago);

    if (!$stmtFactura->execute()) {
        die("Error al crear factura: " . $stmtFactura->error);
    }

    $id_factura = $conn->insert_id;

    // Copiar detalle_cita a detalle_factura
    $sqlDetalles = "SELECT id_servicio, cantidad, subtotal FROM detalle_cita WHERE id_cita = ?";
    $stmtDetalles = $conn->prepare($sqlDetalles);
    $stmtDetalles->bind_param("i", $id_cita);
    $stmtDetalles->execute();
    $detalles = $stmtDetalles->get_result();

    while ($fila = $detalles->fetch_assoc()) {
        $sqlInsertDetalle = "INSERT INTO detalle_factura (id_factura, id_servicio, cantidad, subtotal)
                             VALUES (?, ?, ?, ?)";
        $stmtInsertDetalle = $conn->prepare($sqlInsertDetalle);
        $stmtInsertDetalle->bind_param("iiid", $id_factura, $fila["id_servicio"], $fila["cantidad"], $fila["subtotal"]);
        $stmtInsertDetalle->execute();
        $stmtInsertDetalle->close();
    }

    header("Location: invoice_detail.php?id=" . $id_factura);
    exit();
}
?>