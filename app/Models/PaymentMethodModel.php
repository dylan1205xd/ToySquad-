<?php
declare(strict_types=1);

namespace App\Models;

use App\Payments\PaymentProcessorFactory;
use PDO;
use RuntimeException;

/** Métodos de pago de prueba (tabla `metodos_pago`). */
class PaymentMethodModel extends BaseModel
{
    protected string $table = 'metodos_pago';
    protected string $pk = 'id_metodo_pago';

    /** Métodos activos para el checkout, con el tipo de formulario que usan. */
    public function listActive(): array
    {
        $rows = $this->db->query('SELECT id_metodo_pago, nombre, descripcion, estado FROM metodos_pago WHERE estado = 1 ORDER BY id_metodo_pago')->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn(array $r) => $r + ['kind' => PaymentProcessorFactory::kind((string) $r['nombre'])], $rows);
    }

    /** Todos (para el panel del administrador), con cuántos pagos usaron cada uno. */
    public function listAll(): array
    {
        return $this->db->query(
            'SELECT m.id_metodo_pago, m.nombre, m.descripcion, m.estado,
                    (SELECT COUNT(*) FROM pagos p WHERE p.id_metodo_pago = m.id_metodo_pago) AS usos
             FROM metodos_pago m ORDER BY m.id_metodo_pago'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findActive(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id_metodo_pago, nombre, descripcion FROM metodos_pago WHERE id_metodo_pago = :id AND estado = 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(string $name, string $description): int
    {
        $stmt = $this->db->prepare('SELECT 1 FROM metodos_pago WHERE nombre = :n');
        $stmt->execute(['n' => $name]);
        if ($stmt->fetchColumn()) {
            throw new RuntimeException('Ya existe un método de pago con ese nombre.');
        }
        $ins = $this->db->prepare('INSERT INTO metodos_pago (nombre, descripcion, estado) VALUES (:n, :d, 1)');
        $ins->execute(['n' => $name, 'd' => $description !== '' ? $description : null]);
        return (int) $this->db->lastInsertId();
    }

    public function setActive(int $id, bool $active): void
    {
        $stmt = $this->db->prepare('UPDATE metodos_pago SET estado = :e WHERE id_metodo_pago = :id');
        $stmt->execute(['e' => $active ? 1 : 0, 'id' => $id]);
    }
}
