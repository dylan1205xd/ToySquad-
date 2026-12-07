<?php
declare(strict_types=1);

namespace App\Payments;

/** Resultado inmutable de un cobro simulado. Los estados coinciden con el enum de `pagos.estado`. */
final class PaymentResult
{
    public const APPROVED = 'aprobado';
    public const PENDING = 'pendiente';
    public const REJECTED = 'rechazado';

    public function __construct(
        public readonly string $status,
        public readonly string $reference,
        public readonly string $message
    ) {}

    public function approved(): bool { return $this->status === self::APPROVED; }
    public function pending(): bool { return $this->status === self::PENDING; }
    public function rejected(): bool { return $this->status === self::REJECTED; }
}
