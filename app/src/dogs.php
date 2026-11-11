<?php
include("conexion.php");
$usuarios = $conn->query("SELECT id_usuario, nombre, apellido FROM usuarios ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Canino</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <div class="form-box">
        <h2>Registrar Canino</h2>

        <form action="save_dog.php" method="POST">
            <select name="id_usuario" required>
                <option value="">Seleccione un propietario</option>
                <?php while($usuario = $usuarios->fetch_assoc()): ?>
                    <option value="<?php echo $usuario['id_usuario']; ?>">
                        <?php echo $usuario['nombre'] . " " . $usuario['apellido']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="text" name="nombre" placeholder="Nombre del canino" required>
            <input type="text" name="raza" placeholder="Raza">
            <input type="number" name="edad" placeholder="Edad">

            <select name="sexo">
                <option value="">Seleccione el sexo</option>
                <option value="Macho">Macho</option>
                <option value="Hembra">Hembra</option>
            </select>

            <input type="number" step="0.01" name="peso" placeholder="Peso">
            <input type="date" name="fecha_nacimiento">
            <input type="text" name="microchip" placeholder="Microchip">

            <div class="form-actions">
                <button type="submit">Guardar Canino</button>
                <a href="dashboard_admin.php" class="btn btn-soft">Volver</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>