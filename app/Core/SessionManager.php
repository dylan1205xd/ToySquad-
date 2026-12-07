<?php
namespace App\Core;

final class SessionManager
{
    public const ADMIN = 'ADMINISTRADOR';
    public const BUYER = 'COMPRADOR';

    /** El rol «CLIENTE» de versiones anteriores equivale a COMPRADOR. */
    public static function normalizeRole(string $role): string
    {
        $role = strtoupper(trim($role));
        return $role === 'CLIENTE' ? self::BUYER : $role;
    }

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) return;
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id_usuario' => (int) $user['id_usuario'],
            'nombres' => (string) $user['nombres'],
            'apellidos' => (string) $user['apellidos'],
            'nombre_usuario' => (string) $user['nombre_usuario'],
            'correo' => (string) $user['correo'],
            'rol' => self::normalizeRole((string) $user['rol']),
            'foto_perfil' => $user['foto_perfil'] ?? null,
        ];
        unset($_SESSION['_csrf']);
    }

    public static function user(): ?array
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
    }

    public static function authenticated(): bool
    {
        return self::user() !== null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        if (session_status() === PHP_SESSION_ACTIVE) session_destroy();
    }
}
