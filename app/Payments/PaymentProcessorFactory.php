<?php
declare(strict_types=1);

namespace App\Payments;

/** Elige la clase de simulación según el nombre del método guardado en `metodos_pago`. */
final class PaymentProcessorFactory
{
    private function __construct() {}

    public static function kind(string $methodName): string
    {
        $n = mb_strtolower(trim($methodName));
        return match (true) {
            str_contains($n, 'tarjeta') => 'card',
            (bool) preg_match('/\bpse\b/u', $n) => 'pse',
            str_contains($n, 'nequi'), str_contains($n, 'daviplata') => 'wallet',
            str_contains($n, 'contra') => 'cod',
            default => 'generic',
        };
    }

    public static function for(string $methodName): PaymentProcessor
    {
        return match (self::kind($methodName)) {
            'card' => new CardDemoProcessor(),
            'pse' => new PseDemoProcessor(),
            'wallet' => new WalletDemoProcessor(),
            'cod' => new CashOnDeliveryProcessor(),
            default => new GenericDemoProcessor(),
        };
    }
}
