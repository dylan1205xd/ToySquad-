<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuthMiddleware;
use App\Core\Controller;
use App\Models\ReportModel;
use DateTimeImmutable;

/** Reportes del administrador: pantalla con filtros por fecha y exportación a CSV (abre en Excel). */
class ReportController extends Controller
{
    public const TYPES = [
        'ventas' => 'Ventas por pedido',
        'productos' => 'Productos más vendidos',
        'metodos' => 'Métodos de pago',
        'inventario' => 'Inventario actual',
    ];

    public function __construct(private ReportModel $reports) {}

    public function index(): void
    {
        $user = AuthMiddleware::requireRole('ADMINISTRADOR');
        [$from, $to] = $this->range();
        $this->render('dashboard/reports', [
            'user' => $user,
            'from' => $from,
            'to' => $to,
            'summary' => $this->reports->summary($from, $to),
            'sales' => $this->reports->sales($from, $to, 500),
            'daily' => $this->reports->daily($from, $to),
            'top' => $this->reports->topProducts($from, $to),
            'methods' => $this->reports->byMethod($from, $to),
            'inventory' => $this->reports->inventory(),
            'types' => self::TYPES,
        ]);
    }

    public function csv(): void
    {
        AuthMiddleware::requireRole('ADMINISTRADOR');
        $type = (string) ($_GET['tipo'] ?? 'ventas');
        if (!isset(self::TYPES[$type])) $type = 'ventas';
        [$from, $to] = $this->range();

        switch ($type) {
            case 'productos':
                $headers = ['Producto', 'Franquicia', 'Unidades vendidas', 'Ingresos (COP)'];
                $rows = array_map(fn($r) => [$r['nombre'], $r['franquicia'], (int) $r['unidades'], $this->num($r['ingresos'])], $this->reports->topProducts($from, $to, 100));
                break;
            case 'metodos':
                $headers = ['Método de pago', 'Pagos', 'Aprobados', 'Pendientes', 'Rechazados', 'Monto aprobado (COP)'];
                $rows = array_map(fn($r) => [$r['metodo'], (int) $r['pagos'], (int) $r['aprobados'], (int) $r['pendientes'], (int) $r['rechazados'], $this->num($r['monto_aprobado'])], $this->reports->byMethod($from, $to));
                break;
            case 'inventario':
                $headers = ['Producto', 'Franquicia', 'Categoría', 'Precio (COP)', 'Stock', 'Valor en stock (COP)', 'Estado'];
                $rows = array_map(fn($r) => [$r['nombre'], $r['franquicia'], $r['categoria'], $this->num($r['precio']), (int) $r['stock'], $this->num($r['valor']), (int) $r['estado'] === 1 ? 'Activo' : 'Inactivo'], $this->reports->inventory());
                break;
            default:
                $headers = ['Pedido', 'Fecha', 'Comprador', 'Correo', 'Método de pago', 'Estado del pago', 'Estado del pedido', 'Total (COP)'];
                $rows = array_map(fn($r) => [$r['numero_pedido'], $r['fecha_pedido'], $r['comprador'], $r['correo'], $r['metodo'], $r['estado_pago'], $r['estado'], $this->num($r['total'])], $this->reports->sales($from, $to));
        }

        $name = $type === 'inventario' ? "toysquad_inventario_{$to}.csv" : "toysquad_{$type}_{$from}_a_{$to}.csv";
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('X-Content-Type-Options: nosniff');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM: Excel reconoce las tildes
        fputcsv($out, $headers, ';', '"', '\\');
        foreach ($rows as $row) {
            fputcsv($out, array_map([$this, 'safe'], $row), ';', '"', '\\');
        }
        fclose($out);
        exit;
    }

    /** @return array{0: string, 1: string} fechas Y-m-d; por defecto, los últimos 30 días. */
    private function range(): array
    {
        $parse = static function (mixed $v): ?DateTimeImmutable {
            $v = trim((string) $v);
            $d = DateTimeImmutable::createFromFormat('!Y-m-d', $v);
            return $d && $d->format('Y-m-d') === $v ? $d : null;
        };
        $today = new DateTimeImmutable('today');
        $to = $parse($_GET['hasta'] ?? '') ?? $today;
        $from = $parse($_GET['desde'] ?? '') ?? $today->modify('-29 days');
        if ($from > $to) [$from, $to] = [$to, $from];
        return [$from->format('Y-m-d'), $to->format('Y-m-d')];
    }

    /** Número con coma decimal, como lo espera Excel en español. */
    private function num(mixed $v): string
    {
        return number_format((float) $v, 2, ',', '');
    }

    /** Evita inyección de fórmulas en Excel: un texto que empieza con = + - @ se neutraliza. */
    private function safe(mixed $v): mixed
    {
        if (is_string($v) && $v !== '' && !is_numeric(str_replace(',', '.', $v)) && preg_match('/^[=+\-@\t\r]/', $v)) {
            return "'" . $v;
        }
        return $v;
    }
}
