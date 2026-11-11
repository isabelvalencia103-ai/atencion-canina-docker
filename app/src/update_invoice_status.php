<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "admin") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_factura = $_POST["id_factura"];
    $nuevo_estado = $_POST["estado_pago"];

    // 1. Actualizar estado de la factura
    $sqlFactura = "UPDATE facturas SET estado_pago = ? WHERE id_factura = ?";
    $stmtFactura = $conn->prepare($sqlFactura);

    if (!$stmtFactura) {
        die("Error en la consulta de factura: " . $conn->error);
    }

    $stmtFactura->bind_param("si", $nuevo_estado, $id_factura);

    if ($stmtFactura->execute()) {

        // 2. Buscar la cita asociada a esa factura
        $sqlBuscar = "SELECT id_cita FROM facturas WHERE id_factura = ?";
        $stmtBuscar = $conn->prepare($sqlBuscar);

        if (!$stmtBuscar) {
            die("Error en la consulta de búsqueda: " . $conn->error);
        }

        $stmtBuscar->bind_param("i", $id_factura);
        $stmtBuscar->execute();
        $resultado = $stmtBuscar->get_result();

        if ($fila = $resultado->fetch_assoc()) {
            $id_cita = $fila["id_cita"];

            if (!empty($id_cita)) {
                // 3. Definir estado de cita según estado de factura
                if ($nuevo_estado === "Pagada") {
                    $estado_cita = "Confirmada";
                } elseif ($nuevo_estado === "Anulada") {
                    $estado_cita = "Cancelada";
                } else {
                    $estado_cita = "Programada";
                }

                // 4. Actualizar estado de la cita
                $sqlCita = "UPDATE citas SET estado_cita = ? WHERE id_cita = ?";
                $stmtCita = $conn->prepare($sqlCita);

                if (!$stmtCita) {
                    die("Error en la consulta de cita: " . $conn->error);
                }

                $stmtCita->bind_param("si", $estado_cita, $id_cita);
                $stmtCita->execute();
                $stmtCita->close();
            }
        }

        $stmtBuscar->close();

        echo "<script>alert('Estado actualizado correctamente'); window.location='list_invoices.php';</script>";
        exit();

    } else {
        echo "Error al actualizar factura: " . $stmtFactura->error;
    }

    $stmtFactura->close();
    $conn->close();

} else {
    header("Location: list_invoices.php");
    exit();
}
?>