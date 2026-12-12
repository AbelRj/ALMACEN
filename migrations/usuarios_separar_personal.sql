CREATE TABLE personal (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre_apellido VARCHAR(250) NOT NULL,
    fecha_nacimiento DATE NULL,
    email VARCHAR(250) NULL,
    fabrica_id INT NULL,
    foto_mime VARCHAR(32) NULL,
    foto_contenido MEDIUMBLOB NULL,
    estado ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    telefono VARCHAR(32) NULL,
    redes_sociales VARCHAR(500) NULL,
    CONSTRAINT fk_personal_fabrica FOREIGN KEY (fabrica_id) REFERENCES fabricas (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO personal (id, nombre_apellido, fecha_nacimiento, email, fabrica_id, foto_mime, foto_contenido, estado, telefono, redes_sociales)
SELECT id, nombre_apellido, fecha_nacimiento, email, fabrica_id, foto_mime, foto_contenido, estado, telefono, redes_sociales
FROM usuarios;

ALTER TABLE usuarios ADD COLUMN personal_id INT NULL AFTER id;
UPDATE usuarios SET personal_id = id;
ALTER TABLE usuarios
    MODIFY COLUMN personal_id INT NOT NULL,
    ADD CONSTRAINT uq_usuario_personal UNIQUE (personal_id),
    ADD CONSTRAINT fk_usuario_personal FOREIGN KEY (personal_id) REFERENCES personal (id),
    MODIFY COLUMN token_reset VARCHAR(100) NULL DEFAULT NULL,
    DROP FOREIGN KEY fk_usuario_fabrica,
    DROP COLUMN nombre_apellido,
    DROP COLUMN fecha_nacimiento,
    DROP COLUMN email,
    DROP COLUMN fabrica_id,
    DROP COLUMN foto_mime,
    DROP COLUMN foto_contenido,
    DROP COLUMN estado,
    DROP COLUMN telefono,
    DROP COLUMN redes_sociales;
