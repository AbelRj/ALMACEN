CREATE TABLE IF NOT EXISTS fotos_herramientas (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    mime VARCHAR(32) NOT NULL,
    contenido MEDIUMBLOB NOT NULL
) ENGINE=InnoDB;

ALTER TABLE herramientas
    ADD COLUMN foto_id INT NULL,
    ADD CONSTRAINT fk_herramienta_foto FOREIGN KEY (foto_id) REFERENCES fotos_herramientas (id);
