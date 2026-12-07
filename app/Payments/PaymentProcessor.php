<?php
declare(strict_types=1);

namespace App\Payments;

/**
 * Contrato de un método de pago DE PRUEBA. Cada método (tarjeta, PSE, billetera, contra entrega)
 * implementa esta interfaz a su manera; el checkout solo conoce la interfaz (polimorfismo).
 */
interface PaymentProcessor
{
    /** Tipo de formulario que necesita: card | pse | wallet | cod | generic. */
    public function kind(): string;

    /** Valida los datos enviados. Lanza RuntimeException con un mensaje para el usuario si algo está mal. */
    public function validate(array $input): void;

    /** Simula el cobro. No contacta a ningún banco ni pasarela. */
    public function charge(array $input, float $amount): PaymentResult;
}
