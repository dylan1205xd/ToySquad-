<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

/** Listas de apoyo para los formularios: categorías, franquicias y personajes. */
class CatalogModel
{
    public function __construct(private PDO $db) {}

    public function categories(): array
    {
        return $this->db->query('SELECT id_categoria, nombre FROM categorias WHERE estado = 1 ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function franchises(): array
    {
        return $this->db->query('SELECT id_franquicia, nombre FROM franquicias WHERE estado = 1 ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function characters(): array
    {
        return $this->db->query('SELECT id_personaje, id_franquicia, nombre FROM personajes WHERE estado = 1 ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ¿El personaje existe y pertenece a esa franquicia? */
    public function characterBelongs(int $characterId, int $franchiseId): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM personajes WHERE id_personaje = :p AND id_franquicia = :f');
        $stmt->execute(['p' => $characterId, 'f' => $franchiseId]);
        return (bool) $stmt->fetchColumn();
    }

    public function categoryExists(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM categorias WHERE id_categoria = :i AND estado = 1');
        $stmt->execute(['i' => $id]);
        return (bool) $stmt->fetchColumn();
    }

    public function franchiseExists(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM franquicias WHERE id_franquicia = :i AND estado = 1');
        $stmt->execute(['i' => $id]);
        return (bool) $stmt->fetchColumn();
    }
}
