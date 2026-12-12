UPDATE personal p JOIN usuarios u ON u.personal_id = p.id
SET p.cargo = u.rol
WHERE u.rol IN ('supervisor', 'administrador') AND NOT (p.cargo <=> u.rol);

ALTER TABLE usuarios DROP COLUMN rol;
