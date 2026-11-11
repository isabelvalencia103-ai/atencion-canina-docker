-- Servicio 2: base de datos MySQL de Atencion Canina
-- Este archivo se ejecuta solo la primera vez que se crea el volumen de datos.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    documento VARCHAR(20) NOT NULL,
    telefono VARCHAR(20) NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'cliente') NOT NULL DEFAULT 'cliente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS caninos (
    id_canino INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    raza VARCHAR(100) NULL,
    edad INT NULL,
    sexo VARCHAR(10) NULL,
    peso DECIMAL(6,2) NULL,
    fecha_nacimiento DATE NULL,
    microchip VARCHAR(50) NULL,
    CONSTRAINT fk_caninos_usuarios FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS veterinarios (
    id_veterinario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS motivos_cita (
    id_motivo INT AUTO_INCREMENT PRIMARY KEY,
    nombre_motivo VARCHAR(100) NOT NULL,
    estado VARCHAR(10) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS servicios (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    nombre_servicio VARCHAR(100) NOT NULL,
    costo DECIMAL(10,2) NOT NULL,
    estado VARCHAR(10) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS citas (
    id_cita INT AUTO_INCREMENT PRIMARY KEY,
    id_canino INT NOT NULL,
    id_veterinario INT NOT NULL,
    id_servicio INT NULL,
    id_motivo INT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    motivo VARCHAR(255) NULL,
    estado_cita VARCHAR(20) NOT NULL DEFAULT 'Programada',
    observaciones TEXT NULL,
    CONSTRAINT fk_citas_caninos FOREIGN KEY (id_canino) REFERENCES caninos (id_canino),
    CONSTRAINT fk_citas_veterinarios FOREIGN KEY (id_veterinario) REFERENCES veterinarios (id_veterinario),
    CONSTRAINT fk_citas_servicios FOREIGN KEY (id_servicio) REFERENCES servicios (id_servicio),
    CONSTRAINT fk_citas_motivos FOREIGN KEY (id_motivo) REFERENCES motivos_cita (id_motivo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS detalle_cita (
    id_detalle_cita INT AUTO_INCREMENT PRIMARY KEY,
    id_cita INT NOT NULL,
    id_servicio INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detalle_cita_citas FOREIGN KEY (id_cita) REFERENCES citas (id_cita),
    CONSTRAINT fk_detalle_cita_servicios FOREIGN KEY (id_servicio) REFERENCES servicios (id_servicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS facturas (
    id_factura INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_cita INT NOT NULL UNIQUE,
    fecha_factura DATE NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    metodo_pago VARCHAR(30) NOT NULL DEFAULT 'Pendiente',
    estado_pago VARCHAR(20) NOT NULL DEFAULT 'Pendiente',
    CONSTRAINT fk_facturas_usuarios FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario),
    CONSTRAINT fk_facturas_citas FOREIGN KEY (id_cita) REFERENCES citas (id_cita)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS detalle_factura (
    id_detalle_factura INT AUTO_INCREMENT PRIMARY KEY,
    id_factura INT NOT NULL,
    id_servicio INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detalle_factura_facturas FOREIGN KEY (id_factura) REFERENCES facturas (id_factura),
    CONSTRAINT fk_detalle_factura_servicios FOREIGN KEY (id_servicio) REFERENCES servicios (id_servicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla para la prueba de comunicacion entre contenedores (estado.php)
CREATE TABLE IF NOT EXISTS pruebas_conexion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mensaje VARCHAR(255) NOT NULL,
    contenedor_app VARCHAR(100) NOT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
