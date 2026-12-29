-- Ejecuta este archivo SOLO si ya tienes una base de datos anterior instalada.
-- Haz primero una copia de seguridad desde phpMyAdmin.
ALTER TABLE pedidos ADD COLUMN usuario_id INT UNSIGNED DEFAULT NULL AFTER id;
ALTER TABLE pedidos ADD COLUMN metodo_pago ENUM('contra_entrega') NOT NULL DEFAULT 'contra_entrega' AFTER total;
CREATE INDEX idx_pedidos_usuario ON pedidos (usuario_id);
