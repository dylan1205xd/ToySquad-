<?php
declare(strict_types=1);

namespace App\Models;

use App\Payments\PaymentProcessor;
use PDO;
use RuntimeException;
use Throwable;

/** Pedidos, detalle y pagos (tablas `pedidos`, `detalle_pedido`, `pagos`, `direcciones`). */
class OrderModel extends BaseModel
{
    protected string $table = 'pedidos';
    protected string $pk = 'id_pedido';

    /**
     * Crea los pedidos del carrito (uno por vendedor) y registra el pago simulado, todo en una transacción.
     * Precios y stock se leen de la base con bloqueo de fila: nunca se confía en lo que envía el navegador.
     *  - aprobado  -> pedido «pagado» y se descuenta stock
     *  - pendiente -> pedido «pendiente» (contra entrega) y se reserva stock
     *  - rechazado -> pedido «cancelado», pago «rechazado» y no se toca el stock
     *
     * @param list<array{product: array, qty: int}> $lines
     * @return array{status: string, message: string, reference: string, orders: list<array{id: int, numero: string, total: float}>}
     */
    public function place(int $buyerId, array $address, array $lines, array $method, PaymentProcessor $processor, array $payInput): array
    {
        $this->db->beginTransaction();
        try {
            $lock = $this->db->prepare('SELECT id_producto, id_usuario_vendedor, nombre, precio, stock, estado FROM productos WHERE id_producto = :id FOR UPDATE');
            $bySeller = [];
            $grand = 0.0;
            foreach ($lines as $line) {
                $id = (int) $line['product']['id_producto'];
                $qty = (int) $line['qty'];
                $lock->execute(['id' => $id]);
                $row = $lock->fetch(PDO::FETCH_ASSOC);
                $lock->closeCursor();
                if (!$row || (int) $row['estado'] !== 1) {
                    throw new RuntimeException('«' . $line['product']['nombre'] . '» ya no está disponible.');
                }
                if ($qty < 1 || (int) $row['stock'] < $qty) {
                    throw new RuntimeException('Solo quedan ' . (int) $row['stock'] . ' unidades de «' . $row['nombre'] . '».');
                }
                $price = (float) $row['precio'];
                $bySeller[(int) $row['id_usuario_vendedor']][] = ['id' => $id, 'qty' => $qty, 'price' => $price];
                $grand += $price * $qty;
            }

            $result = $processor->charge($payInput, $grand);
            $reserve = $result->approved() || $result->pending();
            $orderState = $result->approved() ? 'pagado' : ($result->pending() ? 'pendiente' : 'cancelado');
            $addressId = $this->saveAddress($buyerId, $address);

            $insOrder = $this->db->prepare(
                'INSERT INTO pedidos (id_usuario_comprador, id_usuario_vendedor, id_direccion, numero_pedido, descuento, estado, observaciones)
                 VALUES (:comprador, :vendedor, :direccion, :numero, 0, :estado, :obs)'
            );
            $insItem = $this->db->prepare('INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario) VALUES (:p, :prod, :q, :precio)');
            $takeStock = $this->db->prepare('UPDATE productos SET stock = stock - :q WHERE id_producto = :id AND stock >= :q2');
            $insPay = $this->db->prepare('INSERT INTO pagos (id_pedido, id_metodo_pago, referencia, monto, estado) VALUES (:p, :m, :ref, :monto, :estado)');

            $orders = [];
            $multi = count($bySeller) > 1;
            foreach ($bySeller as $sellerId => $items) {
                $numero = 'TS' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
                $insOrder->execute([
                    'comprador' => $buyerId, 'vendedor' => $sellerId, 'direccion' => $addressId, 'numero' => $numero,
                    'estado' => $orderState, 'obs' => 'Pago de prueba (demo): ' . $method['nombre'],
                ]);
                $orderId = (int) $this->db->lastInsertId();
                $total = 0.0;
                foreach ($items as $it) {
                    $insItem->execute(['p' => $orderId, 'prod' => $it['id'], 'q' => $it['qty'], 'precio' => number_format($it['price'], 2, '.', '')]);
                    $total += $it['price'] * $it['qty'];
                    if ($reserve) {
                        $takeStock->execute(['q' => $it['qty'], 'id' => $it['id'], 'q2' => $it['qty']]);
                        if ($takeStock->rowCount() !== 1) throw new RuntimeException('El stock cambió mientras pagabas. Inténtalo de nuevo.');
                    }
                }
                $insPay->execute([
                    'p' => $orderId, 'm' => (int) $method['id_metodo_pago'],
                    'ref' => $multi ? $result->reference . '-' . (count($orders) + 1) : $result->reference,
                    'monto' => number_format($total, 2, '.', ''), 'estado' => $result->status,
                ]);
                $orders[] = ['id' => $orderId, 'numero' => $numero, 'total' => $total];
            }

            $this->db->commit();
            return ['status' => $result->status, 'message' => $result->message, 'reference' => $result->reference, 'orders' => $orders];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /** Última dirección usada por el comprador (para rellenar el formulario). */
    public function lastAddress(int $buyerId): ?array
    {
        $stmt = $this->db->prepare('SELECT direccion, localidad, barrio, ciudad, departamento, referencia FROM direcciones WHERE id_usuario = :u AND estado = 1 ORDER BY id_direccion DESC LIMIT 1');
        $stmt->execute(['u' => $buyerId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /** Pedidos del comprador con total, método y estado del pago, más sus productos. */
    public function listByBuyer(int $buyerId, int $limit = 100): array
    {
        $limit = max(1, min(300, $limit));
        $stmt = $this->db->prepare(
            "SELECT p.id_pedido, p.numero_pedido, p.fecha_pedido, p.estado,
                    (SELECT COALESCE(SUM(d.cantidad * d.precio_unitario), 0) FROM detalle_pedido d WHERE d.id_pedido = p.id_pedido) - p.descuento AS total,
                    mp.nombre AS metodo, pg.estado AS estado_pago, pg.referencia
             FROM pedidos p
             LEFT JOIN pagos pg ON pg.id_pedido = p.id_pedido
             LEFT JOIN metodos_pago mp ON mp.id_metodo_pago = pg.id_metodo_pago
             WHERE p.id_usuario_comprador = :u
             ORDER BY p.id_pedido DESC LIMIT {$limit}"
        );
        $stmt->execute(['u' => $buyerId]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!$orders) return [];

        $ids = array_map(fn($o) => (int) $o['id_pedido'], $orders);
        $in = implode(',', array_fill(0, count($ids), '?'));
        $it = $this->db->prepare("SELECT d.id_pedido, pr.nombre, d.cantidad, d.precio_unitario FROM detalle_pedido d JOIN productos pr ON pr.id_producto = d.id_producto WHERE d.id_pedido IN ($in) ORDER BY d.id_detalle");
        $it->execute($ids);
        $items = [];
        foreach ($it->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $items[(int) $row['id_pedido']][] = $row;
        }
        foreach ($orders as &$o) {
            $o['items'] = $items[(int) $o['id_pedido']] ?? [];
        }
        return $orders;
    }

    /** Reutiliza la dirección si el comprador ya la tiene guardada; si no, la crea. */
    private function saveAddress(int $buyerId, array $a): int
    {
        $find = $this->db->prepare('SELECT id_direccion FROM direcciones WHERE id_usuario = :u AND direccion = :d AND localidad <=> :l AND barrio = :b AND ciudad = :c AND departamento = :dep AND estado = 1 LIMIT 1');
        $find->execute(['u' => $buyerId, 'd' => $a['direccion'], 'l' => $a['localidad'] !== '' ? $a['localidad'] : null, 'b' => $a['barrio'], 'c' => $a['ciudad'], 'dep' => $a['departamento']]);
        $id = $find->fetchColumn();
        if ($id) return (int) $id;

        $ins = $this->db->prepare(
            "INSERT INTO direcciones (id_usuario, alias, direccion, localidad, barrio, ciudad, departamento, referencia, principal, estado)
             VALUES (:u, 'Envío', :d, :l, :b, :c, :dep, :ref, 0, 1)"
        );
        $ins->execute(['u' => $buyerId, 'd' => $a['direccion'], 'l' => $a['localidad'] !== '' ? $a['localidad'] : null, 'b' => $a['barrio'], 'c' => $a['ciudad'], 'dep' => $a['departamento'], 'ref' => $a['referencia'] !== '' ? $a['referencia'] : null]);
        return (int) $this->db->lastInsertId();
    }
}
