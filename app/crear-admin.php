<?php
// Se ejecuta al iniciar el contenedor de la app (antes de Apache).
// 1. Espera a que la base de datos acepte conexiones.
// 2. Crea el usuario administrador con los datos de ADMIN_* del archivo .env, si no existe.
// Reemplaza al antiguo reset_admin.php, que tenia la contrasena escrita en el codigo.
mysqli_report(MYSQLI_REPORT_OFF);

$host = getenv("DB_HOST");
$conn = null;
for ($i = 1; $i <= 30; $i++) {
    $conn = @new mysqli($host, getenv("MYSQL_USER"), getenv("MYSQL_PASSWORD"), getenv("MYSQL_DATABASE"), (int) (getenv("DB_PORT") ?: 3306));
    if (!$conn->connect_error) {
        break;
    }
    fwrite(STDERR, "Esperando a la base de datos en '$host' ($i/30): {$conn->connect_error}\n");
    sleep(2);
}
if ($conn->connect_error) {
    fwrite(STDERR, "No se pudo conectar a '$host'\n");
    exit(1);
}
$conn->set_charset("utf8mb4");

$correo = getenv("ADMIN_EMAIL");
$clave = getenv("ADMIN_PASSWORD");
if (!$correo || !$clave) {
    echo "ADMIN_EMAIL o ADMIN_PASSWORD no definidos: no se crea administrador.\n";
    exit(0);
}

$existe = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
$existe->bind_param("s", $correo);
$existe->execute();
if ($existe->get_result()->num_rows > 0) {
    echo "El administrador $correo ya existe.\n";
    exit(0);
}

$hash = password_hash($clave, PASSWORD_DEFAULT);
$nombre = "Administrador";
$apellido = "Sistema";
$documento = "0000000000";
$rol = "admin";
$crear = $conn->prepare("INSERT INTO usuarios (nombre, apellido, documento, correo, password, rol) VALUES (?, ?, ?, ?, ?, ?)");
$crear->bind_param("ssssss", $nombre, $apellido, $documento, $correo, $hash, $rol);
$crear->execute();
echo "Administrador $correo creado.\n";
