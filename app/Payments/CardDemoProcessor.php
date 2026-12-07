<?php
declare(strict_types=1);

namespace App\Payments;

use DateTimeImmutable;
use RuntimeException;

/**
 * Tarjeta de crédito/débito simulada.
 *  - 4242 4242 4242 4242 (o cualquier número válido) -> aprobado
 *  - termina en 0002 -> rechazado   · termina en 9995 -> fondos insuficientes
 * Los datos de la tarjeta NO se guardan: solo los últimos 4 dígitos dentro de la referencia.
 */
final class CardDemoProcessor extends AbstractDemoProcessor
{
    public function kind(): string { return 'card'; }

    public function validate(array $input): void
    {
        $number = $this->digits($input);
        if (strlen($number) < 13 || strlen($number) > 19 || !$this->luhn($number)) {
            throw new RuntimeException('Número de tarjeta inválido. Para probar usa 4242 4242 4242 4242.');
        }
        $name = $this->text($input, 'card_name');
        if (mb_strlen($name) < 3 || mb_strlen($name) > 60) {
            throw new RuntimeException('Escribe el nombre que aparece en la tarjeta.');
        }
        if (!preg_match('#^(0[1-9]|1[0-2])\s*/\s*(\d{2})$#', $this->text($input, 'card_expiry'), $m)) {
            throw new RuntimeException('La fecha de vencimiento debe tener el formato MM/AA.');
        }
        $end = (new DateTimeImmutable(sprintf('%04d-%02d-01', 2000 + (int) $m[2], (int) $m[1])))
            ->modify('last day of this month')->setTime(23, 59, 59);
        if ($end < new DateTimeImmutable('now')) {
            throw new RuntimeException('La tarjeta está vencida.');
        }
        if (!preg_match('/^\d{3,4}$/', $this->text($input, 'card_cvv'))) {
            throw new RuntimeException('El código de seguridad (CVV) debe tener 3 o 4 dígitos.');
        }
    }

    public function charge(array $input, float $amount): PaymentResult
    {
        $last4 = substr($this->digits($input), -4);
        $ref = $this->reference('CARD', $last4);
        return match ($last4) {
            '0002' => new PaymentResult(PaymentResult::REJECTED, $ref, 'Tarjeta rechazada por el banco emisor (simulación).'),
            '9995' => new PaymentResult(PaymentResult::REJECTED, $ref, 'Fondos insuficientes (simulación).'),
            default => new PaymentResult(PaymentResult::APPROVED, $ref, 'Pago aprobado (simulación).'),
        };
    }

    private function digits(array $input): string
    {
        return preg_replace('/\D+/', '', (string) ($input['card_number'] ?? '')) ?? '';
    }

    /** Algoritmo de Luhn: el mismo control que hacen las tarjetas reales. */
    private function luhn(string $number): bool
    {
        $sum = 0;
        $alt = false;
        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $n = (int) $number[$i];
            if ($alt) { $n *= 2; if ($n > 9) $n -= 9; }
            $sum += $n;
            $alt = !$alt;
        }
        return $sum % 10 === 0;
    }
}
