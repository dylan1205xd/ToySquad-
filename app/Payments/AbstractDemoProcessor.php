<?php
declare(strict_types=1);

namespace App\Payments;

/** Base común de los métodos de prueba: genera referencias únicas con prefijo DEMO. */
abstract class AbstractDemoProcessor implements PaymentProcessor
{
    protected function reference(string $label, string $tail = ''): string
    {
        return 'DEMO-' . $label . ($tail !== '' ? '-' . $tail : '') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }

    protected function text(array $input, string $key): string
    {
        return trim((string) ($input[$key] ?? ''));
    }
}
