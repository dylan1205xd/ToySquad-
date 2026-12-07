<?php
declare(strict_types=1);

namespace App\Payments;

/** Método creado por el administrador sin formulario propio: siempre aprobado (demo). */
final class GenericDemoProcessor extends AbstractDemoProcessor
{
    public function kind(): string { return 'generic'; }

    public function validate(array $input): void {}

    public function charge(array $input, float $amount): PaymentResult
    {
        return new PaymentResult(PaymentResult::APPROVED, $this->reference('GEN'), 'Pago aprobado (simulación).');
    }
}
