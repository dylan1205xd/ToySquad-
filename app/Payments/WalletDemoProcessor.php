<?php
declare(strict_types=1);

namespace App\Payments;

use RuntimeException;

/** Billetera tipo Nequi simulada: celular colombiano de 10 dígitos. Si termina en 0000 se rechaza. */
final class WalletDemoProcessor extends AbstractDemoProcessor
{
    public function kind(): string { return 'wallet'; }

    public function validate(array $input): void
    {
        if (!preg_match('/^3\d{9}$/', $this->text($input, 'wallet_phone'))) {
            throw new RuntimeException('Escribe un celular válido de 10 dígitos (empieza por 3).');
        }
    }

    public function charge(array $input, float $amount): PaymentResult
    {
        $phone = $this->text($input, 'wallet_phone');
        $ref = $this->reference('WALLET', substr($phone, -4));
        return str_ends_with($phone, '0000')
            ? new PaymentResult(PaymentResult::REJECTED, $ref, 'La billetera no tiene saldo suficiente (simulación).')
            : new PaymentResult(PaymentResult::APPROVED, $ref, 'Pago con billetera aprobado (simulación).');
    }
}
