<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Cart;
use App\Models\ProductModel;

/** Convierte el carrito de la sesión en líneas con datos reales de la base (precio, stock, imagen). */
final class CartService
{
    public function __construct(private ProductModel $products) {}

    /**
     * Quita del carrito lo que ya no existe o no tiene stock y ajusta cantidades.
     * @return list<array{product: array, qty: int, subtotal: float}>
     */
    public function lines(): array
    {
        $cart = Cart::all();
        if (!$cart) return [];
        $rows = $this->products->findActiveByIds(array_keys($cart));
        $lines = [];
        foreach ($cart as $id => $qty) {
            $id = (int) $id;
            $p = $rows[$id] ?? null;
            if ($p === null || (int) $p['stock'] <= 0) {
                Cart::remove($id);
                continue;
            }
            $fixed = min((int) $qty, (int) $p['stock']);
            if ($fixed !== (int) $qty) Cart::set($id, $fixed);
            $lines[] = ['product' => $p, 'qty' => $fixed, 'subtotal' => (float) $p['precio'] * $fixed];
        }
        return $lines;
    }

    public function total(array $lines): float
    {
        return (float) array_sum(array_column($lines, 'subtotal'));
    }
}
