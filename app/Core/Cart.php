<?php
declare(strict_types=1);

namespace App\Core;

/** Carrito de compras guardado en la sesión: id_producto => cantidad. */
final class Cart
{
    public const MAX_QTY = 20;
    private const KEY = 'cart';

    /** @return array<int,int> */
    public static function all(): array
    {
        $cart = $_SESSION[self::KEY] ?? [];
        return is_array($cart) ? $cart : [];
    }

    public static function count(): int
    {
        return (int) array_sum(self::all());
    }

    public static function qty(int $id): int
    {
        return (int) (self::all()[$id] ?? 0);
    }

    public static function add(int $id, int $qty = 1): void
    {
        self::set($id, self::qty($id) + max(1, $qty));
    }

    public static function set(int $id, int $qty): void
    {
        $cart = self::all();
        if ($qty <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id] = min(self::MAX_QTY, $qty);
        }
        $_SESSION[self::KEY] = $cart;
    }

    public static function remove(int $id): void
    {
        self::set($id, 0);
    }

    public static function clear(): void
    {
        unset($_SESSION[self::KEY]);
    }
}
