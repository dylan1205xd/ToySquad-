<?php
namespace App\Models;

use PDO;

class DashboardModel
{
    public function __construct(private PDO $db) {}

    public function adminSummary(): array
    {
        return [
            'productos' => (int) $this->db->query('SELECT COUNT(*) FROM productos WHERE estado = 1')->fetchColumn(),
            'categorias' => (int) $this->db->query('SELECT COUNT(*) FROM categorias WHERE estado = 1')->fetchColumn(),
            'valor_inventario' => (float) $this->db->query('SELECT COALESCE(SUM(precio * stock), 0) FROM productos WHERE estado = 1')->fetchColumn(),
            'usuarios' => (int) $this->db->query('SELECT COUNT(*) FROM usuarios WHERE estado = 1')->fetchColumn(),
            'pedidos' => (int) $this->db->query('SELECT COUNT(*) FROM pedidos')->fetchColumn(),
            'ventas' => (float) $this->db->query(
                "SELECT COALESCE((SELECT SUM(d.cantidad * d.precio_unitario) FROM detalle_pedido d JOIN pedidos p ON p.id_pedido = d.id_pedido
                                  WHERE p.estado IN ('pagado','enviado','entregado')), 0)
                      - COALESCE((SELECT SUM(descuento) FROM pedidos WHERE estado IN ('pagado','enviado','entregado')), 0)"
            )->fetchColumn(),
        ];
    }
}
