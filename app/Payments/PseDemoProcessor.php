<?php
declare(strict_types=1);

namespace App\Payments;

use RuntimeException;

/** PSE simulado: eliges un banco de prueba. El banco «rechazo» devuelve un pago rechazado. */
final class PseDemoProcessor extends AbstractDemoProcessor
{
    public const BANKS = [
        'bancolombia' => 'Banco de prueba Alfa',
        'davivienda' => 'Banco de prueba Beta',
        'bogota' => 'Banco de prueba Gamma',
        'rechazo' => 'Banco que rechaza (para probar)',
    ];

    public function kind(): string { return 'pse'; }

    public function validate(array $input): void
    {
        if (!array_key_exists($this->text($input, 'pse_bank'), self::BANKS)) {
            throw new RuntimeException('Selecciona un banco para PSE.');
        }
        if (!in_array($this->text($input, 'pse_person'), ['natural', 'juridica'], true)) {
            throw new RuntimeException('Selecciona el tipo de persona.');
        }
        if (!preg_match('/^\d{6,12}$/', $this->text($input, 'pse_doc'))) {
            throw new RuntimeException('El documento debe tener entre 6 y 12 dígitos.');
        }
    }

    public function charge(array $input, float $amount): PaymentResult
    {
        $ref = $this->reference('PSE');
        return $this->text($input, 'pse_bank') === 'rechazo'
            ? new PaymentResult(PaymentResult::REJECTED, $ref, 'El banco rechazó la transacción PSE (simulación).')
            : new PaymentResult(PaymentResult::APPROVED, $ref, 'Pago PSE aprobado (simulación).');
    }
}
