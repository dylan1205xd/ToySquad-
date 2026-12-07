<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\SessionManager;
use PDO;
use RuntimeException;
use Throwable;

/** Usuarios y sus roles (tablas `usuarios`, `usuario_roles` y `roles`). */
class UserModel extends BaseModel
{
    protected string $table = 'usuarios';
    protected string $pk = 'id_usuario';

    /** Usuarios con su rol actual leído de la base de datos. */
    public function listWithRoles(): array
    {
        $rows = $this->db->query(
            "SELECT u.id_usuario, u.nombres, u.apellidos, u.nombre_usuario, u.correo, u.estado, r.nombre AS rol
             FROM usuarios u
             LEFT JOIN usuario_roles ur ON ur.id_usuario = u.id_usuario
             LEFT JOIN roles r ON r.id_rol = ur.id_rol
             ORDER BY u.id_usuario"
        )->fetchAll(PDO::FETCH_ASSOC);

        $users = [];
        foreach ($rows as $row) {
            $id = (int) $row['id_usuario'];
            $users[$id] ??= $row + ['roles' => []];
            if ($row['rol'] !== null) {
                $users[$id]['roles'][] = SessionManager::normalizeRole((string) $row['rol']);
            }
        }
        return array_values($users);
    }

    /** Deja al usuario con un único rol (ADMINISTRADOR o COMPRADOR). */
    public function setRole(int $userId, string $role): void
    {
        $role = SessionManager::normalizeRole($role);
        if (!in_array($role, [SessionManager::ADMIN, SessionManager::BUYER], true)) {
            throw new RuntimeException('Rol no válido.');
        }
        if (!$this->exists($userId)) {
            throw new RuntimeException('El usuario no existe.');
        }
        $stmt = $this->db->prepare("SELECT id_rol FROM roles WHERE UPPER(nombre) IN (:r, :alt) AND estado = 1 LIMIT 1");
        $stmt->execute(['r' => $role, 'alt' => $role === SessionManager::BUYER ? 'CLIENTE' : $role]);
        $roleId = $stmt->fetchColumn();
        if (!$roleId) {
            throw new RuntimeException("El rol $role no existe o está inactivo en la tabla roles.");
        }

        $this->db->beginTransaction();
        try {
            $del = $this->db->prepare('DELETE FROM usuario_roles WHERE id_usuario = :u');
            $del->bindValue('u', $userId, PDO::PARAM_INT);
            $del->execute();
            $ins = $this->db->prepare('INSERT INTO usuario_roles (id_usuario, id_rol) VALUES (:u, :r)');
            $ins->bindValue('u', $userId, PDO::PARAM_INT);
            $ins->bindValue('r', (int) $roleId, PDO::PARAM_INT);
            $ins->execute();
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
