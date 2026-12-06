ALTER TABLE eliminados_herramientas
    ADD COLUMN foto_id INT NULL,
    ADD CONSTRAINT fk_retirada_foto FOREIGN KEY (foto_id) REFERENCES fotos_herramientas (id);
