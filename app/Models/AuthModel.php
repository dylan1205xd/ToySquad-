<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\SessionManager;
use PDO;
use Throwable;

class AuthModel
{
    public function __construct(private PDO $db) {}

    /** Roles base: si la tabla `roles` no los tiene como ADMINISTRADOR y COMPRADOR, los deja listos. */
    private function ensureRoles(): void
    {
        try {
            $names = $this->db->query('SELECT UPPER(nombre) FROM roles')->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('COMPRADOR', $names, true)) {
                if (in_array('CLIENTE', $names, true)) {
                    $this->db->exec("UPDATE roles SET nombre = 'COMPRADOR', descripcion = 'Usuario que compra figuras en la tienda', estado = 1 WHERE UPPER(nombre) = 'CLIENTE'");
                } else {
                    $this->db->exec("INSERT INTO roles (nombre, descripcion, estado) VALUES ('COMPRADOR', 'Usuario que compra figuras en la tienda', 1)");
                }
            }
            if (!in_array('ADMINISTRADOR', $names, true)) {
                $this->db->exec("INSERT INTO roles (nombre, descripcion, estado) VALUES ('ADMINISTRADOR', 'Administra el catalogo y los usuarios', 1)");
            }
        } catch (Throwable $e) {
            error_log('ToySquad ensureRoles: ' . $e->getMessage());
        }
    }

    /**
     * Busca una cuenta activa por correo o nombre de usuario y devuelve todos sus roles activos
     * (clave `roles`, el de mayor jerarquía primero; `rol` es el primero).
     */
    public function findAccount(string $identifier): ?array
    {
        $this->ensureRoles();
        $sql = "SELECT u.id_usuario, u.nombres, u.apellidos, u.nombre_usuario, u.correo,
                       u.password_hash, u.foto_perfil, u.estado, r.id_rol, UPPER(r.nombre) AS rol
                FROM usuarios AS u
                INNER JOIN usuario_roles AS ur ON ur.id_usuario = u.id_usuario
                INNER JOIN roles AS r ON r.id_rol = ur.id_rol
                WHERE (LOWER(u.correo) = LOWER(:correo) OR LOWER(u.nombre_usuario) = LOWER(:nombre_usuario))
                  AND u.estado = 1 AND r.estado = 1
                  AND UPPER(r.nombre) IN ('ADMINISTRADOR', 'COMPRADOR', 'CLIENTE')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['correo' => trim($identifier), 'nombre_usuario' => trim($identifier)]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!$rows) return null;

        $roles = [];
        foreach ($rows as $row) $roles[] = SessionManager::normalizeRole((string) $row['rol']);
        $roles = array_values(array_unique($roles));
        usort($roles, fn($a, $b) => ($a === SessionManager::ADMIN ? 0 : 1) <=> ($b === SessionManager::ADMIN ? 0 : 1));

        $user = $rows[0];
        $user['roles'] = $roles;
        $user['rol'] = $roles[0];
        return $user;
    }

    /** Compatibilidad: cuenta con su rol principal. */
    public function findActiveUserByIdentifier(string $identifier): ?array
    {
        return $this->findAccount($identifier);
    }

    public function registerClient(array $data): int
    {
        $this->ensureRoles();
        $this->db->beginTransaction();

        try {
            $check = $this->db->prepare(
                'SELECT COUNT(*) FROM usuarios
                 WHERE LOWER(correo) = LOWER(:correo)
                    OR LOWER(nombre_usuario) = LOWER(:nombre_usuario)'
            );
            $check->execute([
                'correo' => trim($data['correo']),
                'nombre_usuario' => trim($data['nombre_usuario']),
            ]);

            if ((int) $check->fetchColumn() > 0) {
                throw new \RuntimeException('El correo o nombre de usuario ya está registrado.');
            }

            $role = $this->db->prepare(
                "SELECT id_rol FROM roles
                 WHERE UPPER(nombre) IN ('COMPRADOR', 'CLIENTE') AND estado = 1
                 LIMIT 1"
            );
            $role->execute();
            $roleId = $role->fetchColumn();

            if (!$roleId) {
                throw new \RuntimeException('No existe un rol COMPRADOR activo en la tabla roles.');
            }

            $insert = $this->db->prepare(
                'INSERT INTO usuarios
                    (nombres, apellidos, nombre_usuario, correo, telefono, password_hash, estado)
                 VALUES
                    (:nombres, :apellidos, :nombre_usuario, :correo, :telefono, :password_hash, 1)'
            );
            $insert->execute([
                'nombres' => trim($data['nombres']),
                'apellidos' => trim($data['apellidos']),
                'nombre_usuario' => trim($data['nombre_usuario']),
                'correo' => strtolower(trim($data['correo'])),
                'telefono' => trim((string) ($data['telefono'] ?? '')) !== ''
                    ? trim((string) $data['telefono'])
                    : null,
                'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]),
            ]);

            $userId = (int) $this->db->lastInsertId();
            $assign = $this->db->prepare(
                'INSERT INTO usuario_roles (id_usuario, id_rol)
                 VALUES (:id_usuario, :id_rol)'
            );
            $assign->execute([
                'id_usuario' => $userId,
                'id_rol' => (int) $roleId,
            ]);

            $this->db->commit();
            return $userId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
