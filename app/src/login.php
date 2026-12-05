<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Atención Canina</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="center-box">
    <div class="form-box">
        <div class="login-logo">
            <img src="assets/img/logo.png" alt="Logo Atención Canina">
        </div>

        <h2>Iniciar Sesión</h2>

        <?php if (isset($_GET['error'])): ?>
            <p style="color:red; text-align:center;">Correo o contraseña incorrectos</p>
        <?php endif; ?>

        <form action="validate_login.php" method="POST">
            <input type="email" name="correo" placeholder="Correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Ingresar</button>
        </form>
    </div>
</div>

</body>
</html>