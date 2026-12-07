<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Consultas de solo lectura para los reportes del administrador.
 * «Venta confirmada» = pedido en estado pagado, enviado o entregado.
 * Las fechas llegan como 'Y-m-d' ya validadas por el controlador.
 */
class ReportModel
{
    private const CONFIRMED = "('pagado','enviado','entregado')";

    public function __construct(private PDO $db) {}

    /** Pedidos del rango con su total calculado (tabla derivada reutilizada por varios reportes). */
    private function base(): string
    {
        return "SELECT p.id_pedido, p.numero_pedido, p.fecha_pedido, p.estado, p.id_usuario_comprador,
                       (SELECT COALESCE(SUM(d.cantidad * d.precio_unitario), 0) FROM detalle_pedido d WHERE d.id_pedido = p.id_pedido) - p.descuento AS total
                FROM pedidos p WHERE p.fecha_pedido BETWEEN :f AND :t";
    }

    private function range(string $from, string $to): array
    {
        return ['f' => $from . ' 00:00:00', 't' => $to . ' 23:59:59'];
    }

    public function summary(string $from, string $to): array
    {
        $c = self::CONFIRMED;
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS pedidos,
                    COALESCE(SUM(CASE WHEN x.estado IN $c THEN x.total END), 0) AS ventas,
                    COALESCE(SUM(CASE WHEN x.estado IN $c THEN 1 ELSE 0 END), 0) AS confirmados,
                    COALESCE(SUM(CASE WHEN x.estado = 'pendiente' THEN x.total END), 0) AS por_cobrar,
                    COALESCE(SUM(CASE WHEN x.estado = 'cancelado' THEN 1 ELSE 0 END), 0) AS cancelados
             FROM ({$this->base()}) x"
        );
        $stmt->execute($this->range($from, $to));
        $r = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $u = $this->db->prepare(
            "SELECT COALESCE(SUM(d.cantidad), 0) FROM detalle_pedido d JOIN pedidos p ON p.id_pedido = d.id_pedido
             WHERE p.estado IN $c AND p.fecha_pedido BETWEEN :f AND :t"
        );
        $u->execute($this->range($from, $to));

        $confirmed = (int) ($r['confirmados'] ?? 0);
        return [
            'pedidos' => (int) ($r['pedidos'] ?? 0),
            'confirmados' => $confirmed,
            'cancelados' => (int) ($r['cancelados'] ?? 0),
            'ventas' => (float) ($r['ventas'] ?? 0),
            'por_cobrar' => (float) ($r['por_cobrar'] ?? 0),
            'ticket' => $confirmed > 0 ? (float) $r['ventas'] / $confirmed : 0.0,
            'unidades' => (int) $u->fetchColumn(),
        ];
    }

    /** Un renglón por pedido: comprador, método, estado del pago y total. */
    public function sales(string $from, string $to, int $limit = 2000): array
    {
        $limit = max(1, min(5000, $limit));
        $stmt = $this->db->prepare(
            "SELECT x.numero_pedido, x.fecha_pedido, CONCAT(u.nombres, ' ', u.apellidos) AS comprador, u.correo,
                    COALESCE(mp.nombre, '—') AS metodo, COALESCE(pg.estado, '—') AS estado_pago, x.estado, x.total
             FROM ({$this->base()}) x
             JOIN usuarios u ON u.id_usuario = x.id_usuario_comprador
             LEFT JOIN pagos pg ON pg.id_pedido = x.id_pedido
             LEFT JOIN metodos_pago mp ON mp.id_metodo_pago = pg.id_metodo_pago
             ORDER BY x.fecha_pedido DESC, x.id_pedido DESC LIMIT {$limit}"
        );
        $stmt->execute($this->range($from, $to));
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function daily(string $from, string $to): array
    {
        $stmt = $this->db->prepare(
            'SELECT DATE(x.fecha_pedido) AS dia, COUNT(*) AS pedidos, SUM(x.total) AS ventas
             FROM (' . $this->base() . ') x
             WHERE x.estado IN ' . self::CONFIRMED . '
             GROUP BY DATE(x.fecha_pedido) ORDER BY dia'
        );
        $stmt->execute($this->range($from, $to));
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function topProducts(string $from, string $to, int $limit = 10): array
    {
        $limit = max(1, min(100, $limit));
        $stmt = $this->db->prepare(
            "SELECT pr.nombre, COALESCE(f.nombre, '—') AS franquicia, SUM(d.cantidad) AS unidades, SUM(d.cantidad * d.precio_unitario) AS ingresos
             FROM detalle_pedido d
             JOIN pedidos p ON p.id_pedido = d.id_pedido
             JOIN productos pr ON pr.id_producto = d.id_producto
             LEFT JOIN franquicias f ON f.id_franquicia = pr.id_franquicia
             WHERE p.estado IN " . self::CONFIRMED . " AND p.fecha_pedido BETWEEN :f AND :t
             GROUP BY pr.id_producto, pr.nombre, f.nombre
             ORDER BY unidades DESC, ingresos DESC LIMIT {$limit}"
        );
        $stmt->execute($this->range($from, $to));
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function byMethod(string $from, string $to): array
    {
        $stmt = $this->db->prepare(
            "SELECT mp.nombre AS metodo, COUNT(*) AS pagos,
                    SUM(CASE WHEN pg.estado = 'aprobado' THEN 1 ELSE 0 END) AS aprobados,
                    SUM(CASE WHEN pg.estado = 'pendiente' THEN 1 ELSE 0 END) AS pendientes,
                    SUM(CASE WHEN pg.estado = 'rechazado' THEN 1 ELSE 0 END) AS rechazados,
                    COALESCE(SUM(CASE WHEN pg.estado = 'aprobado' THEN pg.monto END), 0) AS monto_aprobado
             FROM pagos pg
             JOIN metodos_pago mp ON mp.id_metodo_pago = pg.id_metodo_pago
             JOIN pedidos p ON p.id_pedido = pg.id_pedido
             WHERE p.fecha_pedido BETWEEN :f AND :t
             GROUP BY mp.id_metodo_pago, mp.nombre
             ORDER BY monto_aprobado DESC, pagos DESC"
        );
        $stmt->execute($this->range($from, $to));
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Foto actual del inventario (no depende del rango de fechas). */
    public function inventory(): array
    {
        return $this->db->query(
            "SELECT p.nombre, COALESCE(f.nombre, '—') AS franquicia, COALESCE(c.nombre, '—') AS categoria,
                    p.precio, p.stock, p.precio * p.stock AS valor, p.estado
             FROM productos p
             LEFT JOIN franquicias f ON f.id_franquicia = p.id_franquicia
             LEFT JOIN categorias c ON c.id_categoria = p.id_categoria
             ORDER BY p.stock ASC, p.nombre ASC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }
}
