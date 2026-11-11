<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION["id_usuario"];

$sqlCaninos = "SELECT id_canino, nombre FROM caninos WHERE id_usuario = ? ORDER BY nombre ASC";
$stmtCaninos = $conn->prepare($sqlCaninos);
$stmtCaninos->bind_param("i", $id_usuario);
$stmtCaninos->execute();
$caninos = $stmtCaninos->get_result();

$veterinarios = $conn->query("
    SELECT id_veterinario, nombre, apellido, especialidad
    FROM veterinarios
    ORDER BY nombre ASC
");

$motivos = $conn->query("
    SELECT id_motivo, nombre_motivo
    FROM motivos_cita
    WHERE estado = 'Activo'
    ORDER BY nombre_motivo ASC
");

$id_veterinario = $_GET["id_veterinario"] ?? "";
$fecha = $_GET["fecha"] ?? "";

$horariosBase = [
    "08:00", "09:00", "10:00", "11:00",
    "14:00", "15:00", "16:00", "17:00"
];

$ocupados = [];

if (!empty($id_veterinario) && !empty($fecha)) {
    $sqlOcupados = "
        SELECT hora
        FROM citas
        WHERE id_veterinario = ?
          AND fecha = ?
          AND estado_cita <> 'Cancelada'
        ORDER BY hora ASC
    ";
    $stmtOcupados = $conn->prepare($sqlOcupados);
    $stmtOcupados->bind_param("is", $id_veterinario, $fecha);
    $stmtOcupados->execute();
    $resultadoOcupados = $stmtOcupados->get_result();

    while ($fila = $resultadoOcupados->fetch_assoc()) {
        $ocupados[] = substr($fila["hora"], 0, 5);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar mi cita</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <div class="form-box">
        <h2>Agendar mi cita</h2>

        <?php if (isset($_GET["ok"])): ?>
            <div class="msg ok">Cita registrada correctamente.</div>
        <?php endif; ?>

        <?php if (isset($_GET["error"])): ?>
            <div class="msg error">
                <?php
                if ($_GET["error"] == "ocupado") echo "Ese horario ya está ocupado.";
                elseif ($_GET["error"] == "sin_caninos") echo "Primero debes tener un canino registrado.";
                else echo "No se pudo registrar la cita.";
                ?>
            </div>
        <?php endif; ?>

        <form method="GET" action="book_my_appointment.php">
            <h2 style="font-size:22px;">Consultar disponibilidad</h2>

            <select name="id_veterinario" required>
                <option value="">Seleccione un veterinario</option>
                <?php
                $veterinarios->data_seek(0);
                while($vet = $veterinarios->fetch_assoc()):
                ?>
                    <option value="<?php echo $vet["id_veterinario"]; ?>" <?php if($id_veterinario == $vet["id_veterinario"]) echo "selected"; ?>>
                        <?php echo $vet["nombre"] . " " . $vet["apellido"] . " - " . $vet["especialidad"]; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="date" name="fecha" value="<?php echo htmlspecialchars($fecha); ?>" required>
            <button type="submit">Ver horarios</button>
        </form>

        <?php if (!empty($id_veterinario) && !empty($fecha)): ?>
            <div class="horarios">
                <?php foreach($horariosBase as $hora): ?>
                    <?php if (in_array($hora, $ocupados)): ?>
                        <div class="slot ocupado"><?php echo $hora; ?> - Ocupado</div>
                    <?php else: ?>
                        <div class="slot libre"><?php echo $hora; ?> - Libre</div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="save_my_appointment.php" method="POST">
            <h2 style="font-size:22px;">Registrar cita</h2>

            <select name="id_canino" required>
                <option value="">Seleccione su canino</option>
                <?php while($canino = $caninos->fetch_assoc()): ?>
                    <option value="<?php echo $canino["id_canino"]; ?>">
                        <?php echo $canino["nombre"]; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <select name="id_veterinario" required>
                <option value="">Seleccione un veterinario</option>
                <?php
                $veterinarios->data_seek(0);
                while($vet = $veterinarios->fetch_assoc()):
                ?>
                    <option value="<?php echo $vet["id_veterinario"]; ?>">
                        <?php echo $vet["nombre"] . " " . $vet["apellido"] . " - " . $vet["especialidad"]; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <select name="id_motivo" required>
                <option value="">Seleccione el motivo de la cita</option>
                <?php while($motivo = $motivos->fetch_assoc()): ?>
                    <option value="<?php echo $motivo["id_motivo"]; ?>">
                        <?php echo $motivo["nombre_motivo"]; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="date" name="fecha" required>
            <input type="time" name="hora" required>
            <textarea name="observaciones" rows="4" placeholder="Observaciones"></textarea>

            <div class="form-actions">
                <button type="submit">Agendar mi cita</button>
                <a href="dashboard_cliente.php" class="btn btn-soft">Volver</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>