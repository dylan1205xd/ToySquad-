<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

use App\Core\Database;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\ProductController;
use App\Controllers\UserController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\OrderController;
use App\Controllers\PaymentMethodController;
use App\Controllers\ReportController;
use App\Models\OrderModel;
use App\Models\PaymentMethodModel;
use App\Models\ReportModel;
use App\Services\CartService;
use App\Models\UserModel;
use App\Core\CatalogSeeder;
use App\Core\ImageUploader;
use App\Models\AuthModel;
use App\Models\CatalogModel;
use App\Models\ProductModel;
use App\Models\DashboardModel;

$route = (string) ($_GET['r'] ?? 'dashboard');
try {
    $db = Database::getConnection();
    $auth = new AuthController(new AuthModel($db));
    $products = new ProductModel($db);
    $catalog = new CatalogModel($db);
    $users = new UserModel($db);
    $payments = new PaymentMethodModel($db);
    $orders = new OrderModel($db);
    $cartService = new CartService($products);
    $dashboard = new DashboardController(new DashboardModel($db), $products, $catalog, $users, $payments);
    $userCtl = new UserController($users);
    $productCtl = new ProductController($products, $catalog, new ImageUploader(__DIR__ . '/assets/uploads'), new CatalogSeeder($db, dirname(__DIR__) . '/database/03_catalogo_figuras.sql'));

    switch ($route) {
        case 'login':
            $auth->showLogin();
            break;
        case 'auth.login':
            $auth->login();
            break;
        case 'auth.register':
            $auth->register();
            break;
        case 'auth.logout':
            $auth->logout();
            break;
        case 'product.store':
            $productCtl->store();
            break;
        case 'product.update':
            $productCtl->update();
            break;
        case 'user.role':
            $userCtl->changeRole();
            break;
        case 'product.seed':
            $productCtl->seed();
            break;
        case 'product.toggle':
            $productCtl->toggle();
            break;
        case 'cart':
            (new CartController($cartService, $products))->show();
            break;
        case 'cart.add':
            (new CartController($cartService, $products))->add();
            break;
        case 'cart.update':
            (new CartController($cartService, $products))->update();
            break;
        case 'cart.remove':
            (new CartController($cartService, $products))->remove();
            break;
        case 'checkout':
            (new CheckoutController($cartService, $payments, $orders))->show();
            break;
        case 'checkout.pay':
            (new CheckoutController($cartService, $payments, $orders))->pay();
            break;
        case 'orders':
            (new OrderController($orders))->mine();
            break;
        case 'payment.store':
            (new PaymentMethodController($payments))->store();
            break;
        case 'payment.toggle':
            (new PaymentMethodController($payments))->toggle();
            break;
        case 'report':
            (new ReportController(new ReportModel($db)))->index();
            break;
        case 'report.csv':
            (new ReportController(new ReportModel($db)))->csv();
            break;
        case 'diagnostico':
            require dirname(__DIR__) . '/app/Views/diagnostico.php';
            break;
        case 'dashboard.admin':
            $dashboard->admin();
            break;
        case 'dashboard.client':
            $dashboard->client();
            break;
        case 'dashboard':
        default:
            $dashboard->routeByRole();
            break;
    }
} catch (Throwable $e) {
    error_log('ToySquad application: ' . $e->getMessage());
    http_response_code(500);
    $message = 'No fue posible conectar con la base de datos. Verifica que MySQL esté encendido y revisa config/database.php.'
        . (Database::debug() ? ' [' . $e->getMessage() . ']' : '');
    require dirname(__DIR__) . '/app/Views/error.php';
}
