<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuthMiddleware;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\UserModel;
use RuntimeException;
use Throwable;

/** Gestión de roles de usuarios. Solo el rol ADMINISTRADOR. */
class UserController extends Controller
{
    public function __construct(private UserModel $users) {}

    public function changeRole(): void
    {
        $admin = AuthMiddleware::requireRole('ADMINISTRADOR');
        $this->requirePost();
        try {
            if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
                throw new RuntimeException('La solicitud expiró. Recarga la página e inténtalo de nuevo.');
            }
            $id = (int) ($_POST['id_usuario'] ?? 0);
            if ($id === (int) $admin['id_usuario']) {
                throw new RuntimeException('No puedes cambiar tu propio rol (te quedarías sin acceso al panel).');
            }
            $role = (string) ($_POST['rol'] ?? '');
            $this->users->setRole($id, $role);
            $_SESSION['flash'] = ['type' => 'success', 'text' => 'Rol actualizado correctamente.'];
        } catch (RuntimeException $e) {
            $_SESSION['flash'] = ['type' => 'error', 'text' => $e->getMessage()];
        } catch (Throwable $e) {
            error_log('ToySquad user.role: ' . $e->getMessage());
            $_SESSION['flash'] = ['type' => 'error', 'text' => 'No se pudo cambiar el rol.' . (Database::debug() ? ' [' . $e->getMessage() . ']' : '')];
        }
        $this->redirect('dashboard.admin');
    }
}
