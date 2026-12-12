ALTER TABLE personal MODIFY cargo ENUM('trabajador', 'supervisor', 'administrador', 'operario') NULL;
UPDATE personal SET cargo = 'operario' WHERE cargo = 'trabajador';
ALTER TABLE personal MODIFY cargo ENUM('operario', 'supervisor', 'administrador') NULL;
