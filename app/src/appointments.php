<?php
include("conexion.php");

$caninos = $conn->query("
    SELECT c.id_canino, c.nombre AS nombre_canino, u.nombre AS nombre_usuario, u.apellido
    FROM caninos c
    INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
    ORDER BY c.nombre ASC
");

$veterinarios = $conn->query("
    SELECT id_veterinario, nombre, apellido
    FROM veterinarios
    ORDER BY nombre ASC
");

$motivos = $conn->query("
    SELECT id_motivo, nombre_motivo
    FROM motivos_cita
    WHERE estado = 'Activo'
    ORDER BY nombre_motivo ASC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Cita</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <div class="form-box">
        <h2>Agendar Cita</h2>

        <form action="save_appointment.php" method="POST">
            <select name="id_canino" required>
                <option value="">Seleccione un canino</option>
                <?php while($canino = $caninos->fetch_assoc()): ?>
                    <option value="<?php echo $canino['id_canino']; ?>">
                        <?php echo $canino['nombre_canino'] . " - " . $canino['nombre_usuario'] . " " . $canino['apellido']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <select name="id_veterinario" required>
                <option value="">Seleccione un veterinario</option>
                <?php while($vet = $veterinarios->fetch_assoc()): ?>
                    <option value="<?php echo $vet['id_veterinario']; ?>">
                        <?php echo $vet['nombre'] . " " . $vet['apellido']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <select name="id_motivo" required>
                <option value="">Seleccione un motivo</option>
                <?php while($motivo = $motivos->fetch_assoc()): ?>
                    <option value="<?php echo $motivo['id_motivo']; ?>">
                        <?php echo $motivo['nombre_motivo']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="date" name="fecha" required>
            <input type="time" name="hora" required>
            <textarea name="observaciones" rows="4" placeholder="Observaciones adicionales"></textarea>

            <div class="form-actions">
                <button type="submit">Guardar Cita</button>
                <a href="dashboard_admin.php" class="btn btn-soft">Volver</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>