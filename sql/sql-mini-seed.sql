USE restaurante_mesas;

-- ============================================
--   MESAS
-- ============================================

INSERT INTO mesa (numero, plazas, created_at, updated_at) VALUES
(1, 2, NOW(), NOW()),
(2, 2, NOW(), NOW()),
(3, 4, NOW(), NOW()),
(4, 4, NOW(), NOW()),
(5, 6, NOW(), NOW()),
(6, 6, NOW(), NOW());

-- ============================================
--   TRAMOS HORARIOS
-- ============================================

INSERT INTO tramo_horario (nombre, created_at, updated_at) VALUES
('Comida 13:00 - 15:00', NOW(), NOW()),
('Comida 15:00 - 17:00', NOW(), NOW()),
('Cena 20:00 - 22:00', NOW(), NOW()),
('Cena 22:00 - 00:00', NOW(), NOW());

-- ============================================
--   RESERVA DE EJEMPLO (usuario_id = 1)
-- ============================================

INSERT INTO reserva (usuario_id, mesa_id, tramo_horario_id, fecha, created_at, updated_at)
VALUES
(1, 1, 1, CURDATE(), NOW(), NOW());
