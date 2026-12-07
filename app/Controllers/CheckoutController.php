<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuthMiddleware;
use App\Core\Cart;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\OrderModel;
use App\Models\PaymentMethodModel;
use App\Payments\PaymentProcessorFactory;
use App\Payments\PseDemoProcessor;
use App\Services\BogotaLocalidades;
use App\Services\CartService;
use App\Services\ColombiaGeo;
use RuntimeException;
use Throwable;

/** Pago de prueba: dirección + método de pago simulado. No hay pasarela real. */
class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private PaymentMethodModel $methods,
        private OrderModel $orders
    ) {}

    public function show(): void
    {
        $user = AuthMiddleware::requireAnyRole(['COMPRADOR', 'ADMINISTRADOR']);
        $lines = $this->cart->lines();
        if (!$lines) {
            $this->setFlash('error', 'Tu carrito está vacío.');
            $this->redirect('cart');
        }
        $old = $_SESSION['old'] ?? [];
        unset($_SESSION['old']);
        $address = $old ?: ($this->orders->lastAddress((int) $user['id_usuario']) ?? []);
        $this->render('checkout/index', [
            'user' => $user,
            'lines' => $lines,
            'total' => $this->cart->total($lines),
            'methods' => $this->methods->listActive(),
            'address' => $address,
            'selected' => (int) ($old['id_metodo_pago'] ?? 0),
            'banks' => PseDemoProcessor::BANKS,
            'localidades' => BogotaLocalidades::LISTA,
            'geo' => ColombiaGeo::DEPARTAMENTOS,
            'message' => $this->popFlash(),
            'csrf' => Csrf::token(),
        ]);
    }

    public function pay(): void
    {
        $user = AuthMiddleware::requireAnyRole(['COMPRADOR', 'ADMINISTRADOR']);
        $this->requirePost();
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            $this->setFlash('error', 'La solicitud expiró. Recarga la página e inténtalo de nuevo.');
            $this->redirect('checkout');
        }
        $lines = $this->cart->lines();
        if (!$lines) {
            $this->setFlash('error', 'Tu carrito está vacío.');
            $this->redirect('cart');
        }

        $address = [];
        try {
            $method = $this->methods->findActive((int) ($_POST['id_metodo_pago'] ?? 0));
            if (!$method) throw new RuntimeException('Selecciona un método de pago.');
            $address = $this->readAddress();
            $processor = PaymentProcessorFactory::for((string) $method['nombre']);
            $processor->validate($_POST);
            $outcome = $this->orders->place((int) $user['id_usuario'], $address, $lines, $method, $processor, $_POST);
        } catch (RuntimeException $e) {
            $this->keepForm($address);
            $this->setFlash('error', $e->getMessage());
            $this->redirect('checkout');
        } catch (Throwable $e) {
            error_log('ToySquad checkout.pay: ' . $e->getMessage());
            $this->keepForm($address);
            $this->setFlash('error', 'No se pudo procesar el pago.' . (Database::debug() ? ' [' . $e->getMessage() . ']' : ''));
            $this->redirect('checkout');
        }

        $numbers = implode(', ', array_column($outcome['orders'], 'numero'));
        if ($outcome['status'] === 'rechazado') {
            // El carrito se conserva para reintentar con otro método. El intento queda registrado como pedido cancelado.
            $this->keepForm($address);
            $this->setFlash('error', 'Pago rechazado: ' . $outcome['message'] . ' Puedes intentar con otro método.');
            $this->redirect('checkout');
        }
        Cart::clear();
        $this->setFlash('success', ($outcome['status'] === 'pendiente' ? 'Pedido registrado ' : 'Pago aprobado ')
            . '(' . $numbers . '). ' . $outcome['message'] . ' Referencia: ' . $outcome['reference']);
        $this->redirect('orders');
    }

    /** @return array{direccion: string, departamento: string, ciudad: string, localidad: string, barrio: string, referencia: string} */
    private function readAddress(): array
    {
        $t = static fn(string $k): string => trim((string) ($_POST[$k] ?? ''));
        $a = [
            'direccion' => $t('direccion'), 'departamento' => $t('departamento'), 'ciudad' => $t('ciudad'),
            'localidad' => $t('localidad'), 'barrio' => $t('barrio'), 'referencia' => $t('referencia'),
        ];
        if (!isset(ColombiaGeo::DEPARTAMENTOS[$a['departamento']])) {
            throw new RuntimeException('Selecciona un departamento de la lista.');
        }
        if (!ColombiaGeo::isValid($a['departamento'], $a['ciudad'])) {
            throw new RuntimeException('Selecciona una ciudad que pertenezca al departamento elegido.');
        }
        // La localidad solo aplica (y es obligatoria) en Bogotá D.C.
        if (ColombiaGeo::requiresLocalidad($a['departamento'], $a['ciudad'])) {
            if (!BogotaLocalidades::isValid($a['localidad'])) {
                throw new RuntimeException('Selecciona tu localidad de Bogotá.');
            }
        } else {
            $a['localidad'] = '';
        }
        $limits = ['direccion' => [5, 150, 'La dirección'], 'barrio' => [2, 60, 'El barrio']];
        foreach ($limits as $key => [$min, $max, $label]) {
            $len = mb_strlen($a[$key]);
            if ($len < $min || $len > $max) {
                throw new RuntimeException("$label debe tener entre $min y $max caracteres.");
            }
        }
        if (mb_strlen($a['referencia']) > 150) throw new RuntimeException('La referencia admite máximo 150 caracteres.');
        return $a;
    }

    /** Conserva dirección y método elegido. Nunca se guardan datos de tarjeta. */
    private function keepForm(array $address): void
    {
        $t = static fn(string $k): string => trim((string) ($_POST[$k] ?? ''));
        $_SESSION['old'] = [
            'direccion' => $address['direccion'] ?? $t('direccion'),
            'barrio' => $address['barrio'] ?? $t('barrio'),
            'departamento' => $address['departamento'] ?? $t('departamento'),
            'ciudad' => $address['ciudad'] ?? $t('ciudad'),
            'localidad' => $address['localidad'] ?? $t('localidad'),
            'referencia' => $address['referencia'] ?? $t('referencia'),
            'id_metodo_pago' => (int) ($_POST['id_metodo_pago'] ?? 0),
        ];
    }
}
