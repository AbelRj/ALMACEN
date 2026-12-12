ALTER TABLE personal ADD COLUMN cargo ENUM('trabajador', 'supervisor', 'administrador') NULL;
UPDATE personal p JOIN usuarios u ON u.personal_id = p.id
SET p.cargo = u.rol
WHERE p.cargo IS NULL AND u.rol IN ('supervisor', 'administrador');
