-- Métodos de pago DE PRUEBA (simulación). No hay pasarela real: no se cobra ni se guarda ningún dato de tarjeta.
-- Importar en phpMyAdmin con la base `toysquad`. Se puede ejecutar varias veces.
USE `toysquad`;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO metodos_pago (nombre, descripcion, estado) VALUES
  ('Tarjeta de crédito', 'Demo: usa 4242 4242 4242 4242 para aprobar o 4000 0000 0000 0002 para rechazar', 1),
  ('Tarjeta débito',     'Demo: mismas tarjetas de prueba que la tarjeta de crédito', 1),
  ('PSE',                'Demo: transferencia bancaria simulada, eliges un banco de prueba', 1),
  ('Nequi',              'Demo: billetera simulada con celular de 10 dígitos (termina en 0000 = rechazo)', 1),
  ('Contra entrega',     'Demo: el pedido queda pendiente de pago hasta la entrega', 1)
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);
