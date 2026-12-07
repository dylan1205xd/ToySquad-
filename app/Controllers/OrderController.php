<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuthMiddleware;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\OrderModel;

/** «Mis pedidos»: historial del comprador con el estado de cada pago. */
class OrderController extends Controller
{
    public function __construct(private OrderModel $orders) {}

    public function mine(): void
    {
        $user = AuthMiddleware::requireAnyRole(['COMPRADOR', 'ADMINISTRADOR']);
        $this->render('orders/index', [
            'user' => $user,
            'orders' => $this->orders->listByBuyer((int) $user['id_usuario']),
            'message' => $this->popFlash(),
            'csrf' => Csrf::token(),
        ]);
    }
}
