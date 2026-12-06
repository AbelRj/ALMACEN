ALTER TABLE historial_estado_herramientas
    MODIFY COLUMN estado_nuevo ENUM('bueno', 'malo', 'operativa', 'inoperativa') NOT NULL;

DROP TRIGGER IF EXISTS herramientas_registrar_estado;

START TRANSACTION;
UPDATE herramientas
SET estado = CASE estado WHEN 'bueno' THEN 'operativa' WHEN 'malo' THEN 'inoperativa' END
WHERE estado IN ('bueno', 'malo');

UPDATE eliminados_herramientas
SET estado = CASE estado WHEN 'bueno' THEN 'operativa' WHEN 'malo' THEN 'inoperativa' END
WHERE estado IN ('bueno', 'malo');

UPDATE historial_estado_herramientas
SET estado_anterior = CASE estado_anterior
        WHEN 'bueno' THEN 'operativa' WHEN 'malo' THEN 'inoperativa' ELSE estado_anterior END,
    estado_nuevo = CASE estado_nuevo
        WHEN 'bueno' THEN 'operativa' WHEN 'malo' THEN 'inoperativa' ELSE estado_nuevo END
WHERE estado_anterior IN ('bueno', 'malo') OR estado_nuevo IN ('bueno', 'malo');
COMMIT;

CREATE TRIGGER herramientas_registrar_estado
AFTER UPDATE ON herramientas FOR EACH ROW
    INSERT INTO historial_estado_herramientas (herramienta_id, estado_anterior, estado_nuevo, fecha_utc)
    SELECT NEW.id, OLD.estado, NEW.estado, UTC_TIMESTAMP()
    WHERE NOT (OLD.estado <=> NEW.estado) AND NEW.estado IN ('operativa', 'inoperativa');

ALTER TABLE historial_estado_herramientas
    MODIFY COLUMN estado_nuevo ENUM('operativa', 'inoperativa') NOT NULL;
