<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuthMiddleware;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\PaymentMethodModel;
use RuntimeException;
use Throwable;

/** Alta y activación/desactivación de métodos de pago de prueba. Solo ADMINISTRADOR. */
class PaymentMethodController extends Controller
{
    public function __construct(private PaymentMethodModel $methods) {}

    public function store(): void
    {
        $this->guard();
        try {
            $name = trim((string) ($_POST['nombre'] ?? ''));
            $desc = trim((string) ($_POST['descripcion'] ?? ''));
            if (mb_strlen($name) < 3 || mb_strlen($name) > 45) throw new RuntimeException('El nombre debe tener entre 3 y 45 caracteres.');
            if (mb_strlen($desc) > 150) throw new RuntimeException('La descripción admite máximo 150 caracteres.');
            $this->methods->create($name, $desc);
            $this->setFlash('success', 'Método de pago «' . $name . '» creado (demo).');
        } catch (RuntimeException $e) {
            $this->setFlash('error', $e->getMessage());
        } catch (Throwable $e) {
            error_log('ToySquad payment.store: ' . $e->getMessage());
            $this->setFlash('error', 'No se pudo crear el método de pago.' . (Database::debug() ? ' [' . $e->getMessage() . ']' : ''));
        }
        $this->redirect('dashboard.admin');
    }

    public function toggle(): void
    {
        $this->guard();
        try {
            $id = (int) ($_POST['id_metodo_pago'] ?? 0);
            $method = $id > 0 ? $this->methods->find($id) : null;
            if (!$method) throw new RuntimeException('El método de pago no existe.');
            $activate = (int) $method['estado'] !== 1;
            $this->methods->setActive($id, $activate);
            $this->setFlash('success', '«' . $method['nombre'] . '» ' . ($activate ? 'activado.' : 'desactivado (ya no aparece al pagar).'));
        } catch (RuntimeException $e) {
            $this->setFlash('error', $e->getMessage());
        } catch (Throwable $e) {
            error_log('ToySquad payment.toggle: ' . $e->getMessage());
            $this->setFlash('error', 'No se pudo cambiar el estado.' . (Database::debug() ? ' [' . $e->getMessage() . ']' : ''));
        }
        $this->redirect('dashboard.admin');
    }

    private function guard(): void
    {
        AuthMiddleware::requireRole('ADMINISTRADOR');
        $this->requirePost();
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            $this->setFlash('error', 'La solicitud expiró. Recarga la página e inténtalo de nuevo.');
            $this->redirect('dashboard.admin');
        }
    }
}
