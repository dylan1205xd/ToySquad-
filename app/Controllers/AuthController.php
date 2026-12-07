<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\SessionManager;
use App\Models\AuthModel;
use Throwable;

class AuthController extends Controller
{
    public function __construct(private AuthModel $auth) {}

    public function showLogin(): void
    {
        if (SessionManager::authenticated()) $this->redirect('dashboard');
        $message = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->render('auth/login', ['message' => $message, 'csrf' => Csrf::token()]);
    }

    public function login(): void
    {
        $this->requirePost();
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            $_SESSION['flash'] = ['type' => 'error', 'text' => 'La solicitud expiró. Recarga la página e inténtalo nuevamente.'];
            $this->redirect('login');
        }

        $identifier = trim((string) ($_POST['identificador'] ?? $_POST['correo'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if ($identifier === '' || strlen($identifier) > 100 || $password === '') {
            $_SESSION['flash'] = ['type' => 'error', 'text' => 'Ingresa tu correo electrónico o nombre de usuario y tu contraseña.'];
            $this->redirect('login');
        }

        try {
            $user = $this->auth->findAccount($identifier);
            if (!$user || !password_verify($password, (string) $user['password_hash'])) {
                $_SESSION['flash'] = ['type' => 'error', 'text' => 'Correo o contraseña incorrectos, o cuenta inactiva.'];
                $this->redirect('login');
            }
            // Rol elegido en el formulario: la cuenta debe tenerlo asignado en la base de datos.
            $wanted = SessionManager::normalizeRole((string) ($_POST['rol'] ?? ''));
            if ($wanted !== '') {
                if (!in_array($wanted, $user['roles'], true)) {
                    $_SESSION['flash'] = ['type' => 'error', 'text' => 'Esta cuenta no tiene el rol ' . ($wanted === SessionManager::ADMIN ? 'Administrador' : 'Comprador')
                        . '. Su rol es: ' . implode(', ', array_map(fn($r) => $r === SessionManager::ADMIN ? 'Administrador' : 'Comprador', $user['roles'])) . '.'];
                    $this->redirect('login');
                }
                $user['rol'] = $wanted;
            }
            SessionManager::login($user);
            $this->redirect('dashboard');
        } catch (Throwable $e) {
            error_log('ToySquad login: ' . $e->getMessage());
            $_SESSION['flash'] = ['type' => 'error', 'text' => 'No fue posible validar el acceso. Revisa la conexión con la base de datos.'
                . (Database::debug() ? ' [' . $e->getMessage() . ']' : '')];
            $this->redirect('login');
        }
    }

    public function register(): void
    {
        $this->requirePost();
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            $_SESSION['flash'] = ['type' => 'error', 'text' => 'La solicitud expiró. Recarga la página e inténtalo nuevamente.'];
            $this->redirect('login');
        }

        $data = [
            'nombres' => trim((string) ($_POST['nombres'] ?? '')),
            'apellidos' => trim((string) ($_POST['apellidos'] ?? '')),
            'nombre_usuario' => trim((string) ($_POST['nombre_usuario'] ?? '')),
            'correo' => trim((string) ($_POST['correo'] ?? '')),
            'telefono' => trim((string) ($_POST['telefono'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
        ];
        $password2 = (string) ($_POST['password_confirm'] ?? '');

        if ($data['nombres'] === '' || $data['apellidos'] === '' ||
            !preg_match('/^[A-Za-z0-9_.]{3,30}$/', $data['nombre_usuario']) ||
            !filter_var($data['correo'], FILTER_VALIDATE_EMAIL) ||
            strlen($data['password']) < 8 || strlen($data['password']) > 72 ||
            $data['password'] !== $password2) {
            $_SESSION['flash'] = ['type' => 'error', 'text' => 'Revisa los datos. La contraseña debe tener entre 8 y 72 caracteres y ambas deben coincidir.'];
            $this->redirect('login');
        }

        try {
            $this->auth->registerClient($data);
            $user = $this->auth->findActiveUserByIdentifier($data['correo']);
            if (!$user) throw new \RuntimeException('No fue posible recuperar la cuenta recién creada.');
            SessionManager::login($user);
            $this->redirect('dashboard');
        } catch (Throwable $e) {
            error_log('ToySquad register: ' . $e->getMessage());
            $_SESSION['flash'] = ['type' => 'error', 'text' => $e instanceof \RuntimeException ? $e->getMessage() : 'No fue posible crear la cuenta. Verifica los datos e inténtalo nuevamente.'];
            $this->redirect('login');
        }
    }

    public function logout(): void
    {
        $this->requirePost();
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            exit('La sesión expiró.');
        }
        SessionManager::logout();
        header('Location: ' . url('login'));
        exit;
    }
}
