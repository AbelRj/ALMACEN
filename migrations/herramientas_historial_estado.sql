CREATE TABLE historial_estado_herramientas (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    herramienta_id INT NOT NULL,
    estado_anterior VARCHAR(250) NOT NULL,
    estado_nuevo ENUM('bueno', 'malo') NOT NULL,
    fecha_utc DATETIME NOT NULL,
    INDEX idx_historial_herramienta (herramienta_id, id),
    CONSTRAINT fk_historial_estado_herramienta
        FOREIGN KEY (herramienta_id) REFERENCES herramientas (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TRIGGER herramientas_registrar_estado
AFTER UPDATE ON herramientas FOR EACH ROW
    INSERT INTO historial_estado_herramientas (herramienta_id, estado_anterior, estado_nuevo, fecha_utc)
    SELECT NEW.id, OLD.estado, NEW.estado, UTC_TIMESTAMP()
    WHERE NOT (OLD.estado <=> NEW.estado) AND NEW.estado IN ('bueno', 'malo');
