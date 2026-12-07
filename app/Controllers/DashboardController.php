<?php
namespace App\Controllers;

use App\Core\AuthMiddleware;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\SessionManager;
use App\Models\CatalogModel;
use App\Models\DashboardModel;
use App\Models\PaymentMethodModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardModel $dashboard,
        private ProductModel $products,
        private CatalogModel $catalog,
        private UserModel $users,
        private PaymentMethodModel $paymentMethods
    ) {}

    /** Según el rol de la sesión: ADMINISTRADOR -> panel, COMPRADOR -> tienda. */
    public function routeByRole(): void
    {
        $user = SessionManager::user();
        if (!$user) $this->redirect('login');
        // Cada rama termina con return: sin esto el código seguía hasta logout() y la sesión se destruía.
        if ($user['rol'] === 'ADMINISTRADOR') {
            $this->admin();
            return;
        }
        if ($user['rol'] === 'COMPRADOR') {
            $this->client();
            return;
        }
        SessionManager::logout();
        $this->redirect('login');
    }

    /** Panel de administración: solo ADMINISTRADOR. */
    public function admin(): void
    {
        $user = AuthMiddleware::requireRole('ADMINISTRADOR');
        $this->render('dashboard/admin', [
            'user' => $user,
            'summary' => $this->dashboard->adminSummary(),
            'products' => $this->products->listAll(),
            'users' => $this->users->listWithRoles(),
            'paymentMethods' => $this->paymentMethods->listAll(),
            'categories' => $this->catalog->categories(),
            'franchises' => $this->catalog->franchises(),
            'characters' => $this->catalog->characters(),
            'message' => $this->takeFlash(),
            'csrf' => Csrf::token(),
        ]);
    }

    /** Tienda: la ven COMPRADOR y también ADMINISTRADOR (para revisar cómo queda). */
    public function client(): void
    {
        $user = AuthMiddleware::requireAnyRole(['COMPRADOR', 'ADMINISTRADOR']);
        $this->render('dashboard/client', [
            'user' => $user,
            'products' => $this->products->listActive(),
            'message' => $this->takeFlash(),
            'csrf' => Csrf::token(),
        ]);
    }

    private function takeFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}
