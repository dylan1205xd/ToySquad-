<?php
declare(strict_types=1);

namespace App\Payments;

/** Contra entrega: no se cobra ahora, el pago queda PENDIENTE hasta la entrega. */
final class CashOnDeliveryProcessor extends AbstractDemoProcessor
{
    public function kind(): string { return 'cod'; }

    public function validate(array $input): void {}

    public function charge(array $input, float $amount): PaymentResult
    {
        return new PaymentResult(PaymentResult::PENDING, $this->reference('COD'), 'Pedido registrado: pagarás al recibirlo (simulación).');
    }
}
