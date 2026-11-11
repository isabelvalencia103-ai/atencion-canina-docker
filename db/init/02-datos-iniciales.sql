-- Datos de catalogo para que la aplicacion funcione desde el primer arranque.
-- El usuario administrador NO se crea aqui: lo crea la app con ADMIN_EMAIL y ADMIN_PASSWORD del .env.
SET NAMES utf8mb4;

INSERT INTO veterinarios (nombre, apellido, especialidad) VALUES
    ('Laura', 'Gómez', 'Medicina general'),
    ('Andrés', 'Restrepo', 'Cirugía'),
    ('Camila', 'Ospina', 'Dermatología');

INSERT INTO motivos_cita (nombre_motivo, estado) VALUES
    ('Consulta general', 'Activo'),
    ('Vacunación', 'Activo'),
    ('Desparasitación', 'Activo'),
    ('Control posoperatorio', 'Activo'),
    ('Baño y peluquería', 'Activo');

INSERT INTO servicios (nombre_servicio, costo, estado) VALUES
    ('Consulta veterinaria', 60000, 'Activo'),
    ('Vacuna antirrábica', 45000, 'Activo'),
    ('Desparasitación', 35000, 'Activo'),
    ('Baño y peluquería', 50000, 'Activo'),
    ('Ecografía', 120000, 'Activo');
