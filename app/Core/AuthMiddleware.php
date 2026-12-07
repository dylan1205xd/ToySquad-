<?php
namespace App\Core;

final class AuthMiddleware
{
    /** Solo permite un rol (ej. ADMINISTRADOR). */
    public static function requireRole(string $role): array
    {
        return self::requireAnyRole([$role]);
    }

    /** Permite cualquiera de los roles indicados; si no hay sesión va al login. */
    public static function requireAnyRole(array $roles): array
    {
        $user = SessionManager::user();
        if (!$user) {
            header('Location: ' . url('login'));
            exit;
        }
        $roles = array_map([SessionManager::class, 'normalizeRole'], $roles);
        if (!in_array(SessionManager::normalizeRole($user['rol']), $roles, true)) {
            header('Location: ' . url('dashboard'));
            exit;
        }
        return $user;
    }
}
