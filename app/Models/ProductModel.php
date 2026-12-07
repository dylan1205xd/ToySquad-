<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use Throwable;

/** CRUD de productos (tablas `productos` y `producto_imagenes`). */
class ProductModel extends BaseModel
{
    protected string $table = 'productos';
    protected string $pk = 'id_producto';

    private const SELECT = "SELECT p.id_producto, p.nombre, p.descripcion, p.precio, p.stock, p.condicion,
                p.rareza, p.marca_fabricante, p.permite_intercambio, p.estado,
                p.id_categoria, p.id_franquicia, p.id_personaje,
                c.nombre AS categoria, f.nombre AS franquicia, pe.nombre AS personaje,
                (SELECT pi.url_imagen FROM producto_imagenes pi
                  WHERE pi.id_producto = p.id_producto
                  ORDER BY pi.principal DESC, pi.orden ASC LIMIT 1) AS imagen
            FROM productos p
            LEFT JOIN categorias c ON c.id_categoria = p.id_categoria
            LEFT JOIN franquicias f ON f.id_franquicia = p.id_franquicia
            LEFT JOIN personajes pe ON pe.id_personaje = p.id_personaje";

    /** Vitrina de la tienda: solo activos y con stock. */
    public function listActive(int $limit = 100): array
    {
        $limit = max(1, min(500, $limit));
        return $this->db->query(self::SELECT . " WHERE p.estado = 1 AND p.stock > 0
            ORDER BY p.fecha_publicacion DESC, p.id_producto DESC LIMIT {$limit}")->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Inventario del administrador: todos, activos e inactivos. */
    public function listAll(int $limit = 200): array
    {
        $limit = max(1, min(500, $limit));
        return $this->db->query(self::SELECT . " ORDER BY p.id_producto DESC LIMIT {$limit}")->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Productos activos por id (para el carrito), indexados por id_producto. */
    public function findActiveByIds(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (!$ids) return [];
        $in = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare(self::SELECT . " WHERE p.estado = 1 AND p.id_producto IN ($in)");
        $stmt->execute($ids);
        $rows = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $rows[(int) $r['id_producto']] = $r;
        }
        return $rows;
    }

    /** Inserta el producto y su imagen principal en una sola transacción. */
    public function create(array $d, int $sellerId, ?string $image): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO productos
                   (id_usuario_vendedor, id_categoria, id_franquicia, id_personaje, nombre, descripcion,
                    precio, stock, condicion, rareza, marca_fabricante, permite_intercambio, estado)
                 VALUES
                   (:vendedor, :categoria, :franquicia, :personaje, :nombre, :descripcion,
                    :precio, :stock, :condicion, :rareza, :marca, :intercambio, 1)'
            );
            $stmt->execute($this->params($d) + ['vendedor' => $sellerId]);
            $id = (int) $this->db->lastInsertId();
            if ($image !== null) {
                $this->insertImage($id, $image);
            }
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function update(int $id, array $d, ?string $image): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'UPDATE productos SET id_categoria = :categoria, id_franquicia = :franquicia,
                    id_personaje = :personaje, nombre = :nombre, descripcion = :descripcion,
                    precio = :precio, stock = :stock, condicion = :condicion, rareza = :rareza,
                    marca_fabricante = :marca, permite_intercambio = :intercambio
                 WHERE id_producto = :id'
            );
            $stmt->execute($this->params($d) + ['id' => $id]);

            if ($image !== null) {
                $upd = $this->db->prepare('UPDATE producto_imagenes SET url_imagen = :url WHERE id_producto = :id AND principal = 1');
                $upd->execute(['url' => $image, 'id' => $id]);
                if ($upd->rowCount() === 0) {
                    $this->insertImage($id, $image);
                }
            }
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /** Borrado lógico: se conserva el historial de pedidos. */
    public function setActive(int $id, bool $active): void
    {
        $stmt = $this->db->prepare('UPDATE productos SET estado = :e WHERE id_producto = :id');
        $stmt->execute(['e' => $active ? 1 : 0, 'id' => $id]);
    }

    private function insertImage(int $productId, string $url): void
    {
        $stmt = $this->db->prepare('INSERT INTO producto_imagenes (id_producto, url_imagen, principal, orden) VALUES (:id, :url, 1, 0)');
        $stmt->execute(['id' => $productId, 'url' => $url]);
    }

    private function params(array $d): array
    {
        return [
            'categoria'   => (int) $d['id_categoria'],
            'franquicia'  => (int) $d['id_franquicia'],
            'personaje'   => $d['id_personaje'] !== null ? (int) $d['id_personaje'] : null,
            'nombre'      => $d['nombre'],
            'descripcion' => $d['descripcion'] !== '' ? $d['descripcion'] : null,
            'precio'      => $d['precio'],
            'stock'       => (int) $d['stock'],
            'condicion'   => $d['condicion'],
            'rareza'      => $d['rareza'] !== '' ? $d['rareza'] : null,
            'marca'       => $d['marca_fabricante'] !== '' ? $d['marca_fabricante'] : null,
            'intercambio' => (int) $d['permite_intercambio'],
        ];
    }
}
