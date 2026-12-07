<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Clase base (abstracta) de los modelos de catálogo.
 * Cada modelo hijo declara su tabla y su llave primaria y hereda find()/exists().
 */
abstract class BaseModel
{
    protected string $table;
    protected string $pk;

    public function __construct(protected PDO $db) {}

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$this->pk} = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function exists(int $id): bool
    {
        return $this->find($id) !== null;
    }
}
