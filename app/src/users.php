<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Usuario</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <div class="form-box">
        <h2>Registrar Usuario</h2>

        <form action="save_user.php" method="POST">
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="apellido" placeholder="Apellido" required>
            <input type="text" name="documento" placeholder="Documento" required>
            <input type="text" name="telefono" placeholder="Teléfono">
            <input type="email" name="correo" placeholder="Correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>

            <div class="form-actions">
                <button type="submit">Guardar Usuario</button>
                <a href="dashboard_admin.php" class="btn btn-soft">Volver</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>