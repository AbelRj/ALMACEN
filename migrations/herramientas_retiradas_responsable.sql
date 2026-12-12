ALTER TABLE eliminados_herramientas
    ADD COLUMN responsable_personal_id INT NULL,
    ADD COLUMN responsable_nombre VARCHAR(250) NULL,
    ADD CONSTRAINT fk_retirada_responsable
        FOREIGN KEY (responsable_personal_id) REFERENCES personal(id) ON DELETE SET NULL;
