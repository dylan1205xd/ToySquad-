-- Pedidos de EJEMPLO para ver los reportes con datos (opcional). Requiere 03_catalogo_figuras.sql y 05_metodos_pago_demo.sql.
-- Se puede ejecutar varias veces: no duplica nada. No modifica el stock.
USE `toysquad`;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO direcciones (id_usuario, alias, direccion, localidad, barrio, ciudad, departamento, principal, estado)
SELECT 2, 'Casa', 'Calle 45 # 12-30', 'Chapinero', 'Chapinero', 'Bogotá D.C.', 'Bogotá D.C.', 1, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM direcciones WHERE id_usuario = 2);

INSERT INTO pedidos (id_usuario_comprador, id_usuario_vendedor, id_direccion, numero_pedido, fecha_pedido, descuento, estado, observaciones)
SELECT 2, 1, (SELECT MIN(id_direccion) FROM direcciones WHERE id_usuario = 2), v.n, NOW() - INTERVAL v.d DAY, 0, v.e, 'Pedido de ejemplo (demo)'
FROM (SELECT 'TSDEMO-001' AS n, 20 AS d, 'entregado' AS e
      UNION ALL SELECT 'TSDEMO-002', 14, 'entregado'
      UNION ALL SELECT 'TSDEMO-003', 9, 'pagado'
      UNION ALL SELECT 'TSDEMO-004', 5, 'enviado'
      UNION ALL SELECT 'TSDEMO-005', 2, 'pendiente'
      UNION ALL SELECT 'TSDEMO-006', 1, 'cancelado') v
WHERE NOT EXISTS (SELECT 1 FROM pedidos WHERE numero_pedido LIKE 'TSDEMO-%');

INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario)
SELECT p.id_pedido, pr.id_producto, v.q, pr.precio
FROM (SELECT 'TSDEMO-001' AS n, 1 AS pid, 1 AS q
      UNION ALL SELECT 'TSDEMO-001', 8, 1
      UNION ALL SELECT 'TSDEMO-002', 5, 2
      UNION ALL SELECT 'TSDEMO-003', 3, 1
      UNION ALL SELECT 'TSDEMO-003', 7, 1
      UNION ALL SELECT 'TSDEMO-004', 2, 1
      UNION ALL SELECT 'TSDEMO-005', 10, 1
      UNION ALL SELECT 'TSDEMO-006', 6, 1) v
JOIN pedidos p ON p.numero_pedido = v.n
JOIN productos pr ON pr.id_producto = v.pid
WHERE NOT EXISTS (SELECT 1 FROM detalle_pedido d WHERE d.id_pedido = p.id_pedido);

INSERT INTO pagos (id_pedido, id_metodo_pago, referencia, monto, fecha_pago, estado)
SELECT p.id_pedido, mp.id_metodo_pago, CONCAT('DEMO-', v.n), 
       (SELECT SUM(d.cantidad * d.precio_unitario) FROM detalle_pedido d WHERE d.id_pedido = p.id_pedido),
       p.fecha_pedido, v.e
FROM (SELECT 'TSDEMO-001' AS n, 'Tarjeta de crédito' AS m, 'aprobado' AS e
      UNION ALL SELECT 'TSDEMO-002', 'PSE', 'aprobado'
      UNION ALL SELECT 'TSDEMO-003', 'Nequi', 'aprobado'
      UNION ALL SELECT 'TSDEMO-004', 'Tarjeta débito', 'aprobado'
      UNION ALL SELECT 'TSDEMO-005', 'Contra entrega', 'pendiente'
      UNION ALL SELECT 'TSDEMO-006', 'Tarjeta de crédito', 'rechazado') v
JOIN pedidos p ON p.numero_pedido = v.n
JOIN metodos_pago mp ON mp.nombre = v.m
WHERE NOT EXISTS (SELECT 1 FROM pagos g WHERE g.id_pedido = p.id_pedido);
