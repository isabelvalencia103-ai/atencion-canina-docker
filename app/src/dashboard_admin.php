<?php
session_start();

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "admin") {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<div class="contenedor">

    <div class="topbar">
        <div class="brand">
            <img src="assets/img/logo.png" alt="Logo Atención Canina">
            <div class="brand-text">
                <h1>Panel Administrador</h1>
                <p>Bienvenida, <?php echo htmlspecialchars($_SESSION["nombre"]); ?></p>
            </div>
        </div>

        <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
    </div>

    <div class="banner-box">
        <img src="assets/img/banner.png" alt="Banner Atención Canina">
    </div>

    <div class="menu-grid">
        <div class="menu-card"><a href="users.php">Registrar Usuario</a></div>
        <div class="menu-card"><a href="dogs.php">Registrar Canino</a></div>
        <div class="menu-card"><a href="appointments.php">Agendar Cita</a></div>
        <div class="menu-card"><a href="list_appointments.php">Gestionar Citas</a></div>
        <div class="menu-card"><a href="list_invoices.php">Ver Facturas</a></div>
    </div>

</div>

</body>
</html>