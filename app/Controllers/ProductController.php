<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuthMiddleware;
use App\Core\CatalogSeeder;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\ImageUploader;
use App\Models\CatalogModel;
use App\Models\ProductModel;
use RuntimeException;
use Throwable;

/** Crear, editar y activar/desactivar productos. Solo el rol ADMINISTRADOR. */
class ProductController extends Controller
{
    private const CONDITIONS = ['nuevo', 'sellado', 'usado'];

    public function __construct(
        private ProductModel $products,
        private CatalogModel $catalog,
        private ImageUploader $uploader,
        private ?CatalogSeeder $seeder = null
    ) {}

    public function store(): void
    {
        $user = $this->guard();
        try {
            [$data, $image] = $this->readForm();
            $id = $this->products->create($data, (int) $user['id_usuario'], $image);
            $this->flash('success', 'Producto «' . $data['nombre'] . '» creado correctamente (#' . $id . ').');
        } catch (RuntimeException $e) {
            $this->flash('error', $e->getMessage());
        } catch (Throwable $e) {
            error_log('ToySquad product.store: ' . $e->getMessage());
            $this->flash('error', 'No se pudo guardar el producto.' . $this->debugInfo($e));
        }
        $this->redirect('dashboard.admin');
    }

    public function update(): void
    {
        $this->guard();
        try {
            $id = (int) ($_POST['id_producto'] ?? 0);
            if ($id <= 0 || !$this->products->exists($id)) {
                throw new RuntimeException('El producto no existe.');
            }
            [$data, $image] = $this->readForm();
            $this->products->update($id, $data, $image);
            $this->flash('success', 'Producto «' . $data['nombre'] . '» actualizado.');
        } catch (RuntimeException $e) {
            $this->flash('error', $e->getMessage());
        } catch (Throwable $e) {
            error_log('ToySquad product.update: ' . $e->getMessage());
            $this->flash('error', 'No se pudo actualizar el producto.' . $this->debugInfo($e));
        }
        $this->redirect('dashboard.admin');
    }

    /** Carga el catálogo de figuras de ejemplo (categorías, franquicias, productos e imágenes). */
    public function seed(): void
    {
        $this->guard();
        try {
            if ($this->seeder === null) throw new RuntimeException('Sembrador no disponible.');
            $this->seeder->run();
            $this->flash('success', 'Catálogo de ejemplo cargado: ya puedes ver las figuras en la tienda.');
        } catch (RuntimeException $e) {
            $this->flash('error', $e->getMessage());
        } catch (Throwable $e) {
            error_log('ToySquad product.seed: ' . $e->getMessage());
            $this->flash('error', 'No se pudo cargar el catálogo. Revisa que la base tenga el usuario administrador (id 1).' . $this->debugInfo($e));
        }
        $this->redirect('dashboard.admin');
    }

    public function toggle(): void
    {
        $this->guard();
        try {
            $id = (int) ($_POST['id_producto'] ?? 0);
            $product = $id > 0 ? $this->products->find($id) : null;
            if (!$product) {
                throw new RuntimeException('El producto no existe.');
            }
            $activate = (int) $product['estado'] !== 1;
            $this->products->setActive($id, $activate);
            $this->flash('success', 'Producto «' . $product['nombre'] . '» ' . ($activate ? 'activado.' : 'desactivado (ya no se ve en la tienda).'));
        } catch (RuntimeException $e) {
            $this->flash('error', $e->getMessage());
        } catch (Throwable $e) {
            error_log('ToySquad product.toggle: ' . $e->getMessage());
            $this->flash('error', 'No se pudo cambiar el estado.' . $this->debugInfo($e));
        }
        $this->redirect('dashboard.admin');
    }

    /** Rol ADMINISTRADOR + POST + token CSRF. El rol se valida siempre en el servidor. */
    private function guard(): array
    {
        $user = AuthMiddleware::requireRole('ADMINISTRADOR');
        $this->requirePost();
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            $this->flash('error', 'La solicitud expiró. Recarga la página e inténtalo de nuevo.');
            $this->redirect('dashboard.admin');
        }
        return $user;
    }

    /** @return array{0: array, 1: ?string} datos validados y ruta de imagen */
    private function readForm(): array
    {
        $text = static fn(string $k): string => trim((string) ($_POST[$k] ?? ''));

        $nombre = $text('nombre');
        if (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 100) {
            throw new RuntimeException('El nombre debe tener entre 3 y 100 caracteres.');
        }
        $precioRaw = str_replace(['.', ' ', '$'], '', $text('precio'));
        $precioRaw = str_replace(',', '.', $precioRaw);
        if (!is_numeric($precioRaw) || (float) $precioRaw <= 0 || (float) $precioRaw > 99999999.99) {
            throw new RuntimeException('El precio debe ser un número mayor que 0.');
        }
        $stockRaw = $text('stock');
        if (!ctype_digit($stockRaw) || (int) $stockRaw > 99999) {
            throw new RuntimeException('El stock debe ser un número entero entre 0 y 99999.');
        }
        $condicion = $text('condicion');
        if (!in_array($condicion, self::CONDITIONS, true)) {
            throw new RuntimeException('Selecciona la condición del producto.');
        }
        $cat = (int) $text('id_categoria');
        $fra = (int) $text('id_franquicia');
        if (!$this->catalog->categoryExists($cat)) throw new RuntimeException('Selecciona una categoría válida.');
        if (!$this->catalog->franchiseExists($fra)) throw new RuntimeException('Selecciona una franquicia válida.');

        $per = $text('id_personaje') !== '' ? (int) $text('id_personaje') : null;
        if ($per !== null && !$this->catalog->characterBelongs($per, $fra)) {
            throw new RuntimeException('El personaje no pertenece a la franquicia elegida.');
        }
        foreach (['descripcion' => 1000, 'rareza' => 30, 'marca_fabricante' => 60] as $campo => $max) {
            if (mb_strlen($text($campo)) > $max) throw new RuntimeException("El campo $campo admite máximo $max caracteres.");
        }

        // Imagen: archivo subido (prioridad) o dirección https de internet.
        $image = $this->uploader->save($_FILES['imagen'] ?? null);
        if ($image === null && $text('imagen_url') !== '') {
            $url = $text('imagen_url');
            if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $url) || strlen($url) > 255) {
                throw new RuntimeException('La dirección de la imagen no es válida (debe empezar por http:// o https://).');
            }
            $image = $url;
        }

        return [[
            'nombre' => $nombre,
            'descripcion' => $text('descripcion'),
            'precio' => number_format((float) $precioRaw, 2, '.', ''),
            'stock' => (int) $stockRaw,
            'condicion' => $condicion,
            'id_categoria' => $cat,
            'id_franquicia' => $fra,
            'id_personaje' => $per,
            'rareza' => $text('rareza'),
            'marca_fabricante' => $text('marca_fabricante'),
            'permite_intercambio' => isset($_POST['permite_intercambio']) ? 1 : 0,
        ], $image];
    }

    private function flash(string $type, string $text): void
    {
        $_SESSION['flash'] = ['type' => $type, 'text' => $text];
    }

    private function debugInfo(Throwable $e): string
    {
        return \App\Core\Database::debug() ? ' [' . $e->getMessage() . ']' : '';
    }
}
