<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuthMiddleware;
use App\Core\Cart;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\ProductModel;
use App\Services\CartService;

/** Carrito de compras. Lo usan COMPRADOR y ADMINISTRADOR (para probar el flujo). */
class CartController extends Controller
{
    public function __construct(private CartService $cart, private ProductModel $products) {}

    public function show(): void
    {
        $user = AuthMiddleware::requireAnyRole(['COMPRADOR', 'ADMINISTRADOR']);
        $lines = $this->cart->lines();
        $this->render('cart/index', [
            'user' => $user,
            'lines' => $lines,
            'total' => $this->cart->total($lines),
            'message' => $this->popFlash(),
            'csrf' => Csrf::token(),
        ]);
    }

    public function add(): void
    {
        $this->guard();
        $id = (int) ($_POST['id_producto'] ?? 0);
        $product = $id > 0 ? $this->products->find($id) : null;
        $next = ($_POST['next'] ?? '') === 'cart' ? 'cart' : 'dashboard.client';
        if (!$product || (int) $product['estado'] !== 1 || (int) $product['stock'] < 1) {
            $this->setFlash('error', 'Ese producto no está disponible.');
            $this->redirect($next);
        }
        if (Cart::qty($id) >= (int) $product['stock']) {
            $this->setFlash('error', 'Ya tienes en el carrito todas las unidades disponibles de «' . $product['nombre'] . '».');
            $this->redirect($next);
        }
        Cart::add($id);
        $this->setFlash('success', '«' . $product['nombre'] . '» se agregó al carrito.');
        $this->redirect($next);
    }

    public function update(): void
    {
        $this->guard();
        $id = (int) ($_POST['id_producto'] ?? 0);
        $qty = (int) ($_POST['cantidad'] ?? 0);
        $product = $id > 0 ? $this->products->find($id) : null;
        if ($product && Cart::qty($id) > 0) {
            Cart::set($id, min($qty, (int) $product['stock']));
            $this->setFlash('success', 'Carrito actualizado.');
        }
        $this->redirect('cart');
    }

    public function remove(): void
    {
        $this->guard();
        Cart::remove((int) ($_POST['id_producto'] ?? 0));
        $this->setFlash('success', 'Producto quitado del carrito.');
        $this->redirect('cart');
    }

    private function guard(): array
    {
        $user = AuthMiddleware::requireAnyRole(['COMPRADOR', 'ADMINISTRADOR']);
        $this->requirePost();
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            $this->setFlash('error', 'La solicitud expiró. Recarga la página e inténtalo de nuevo.');
            $this->redirect('cart');
        }
        return $user;
    }
}
