<?php
declare(strict_types=1);

namespace App\Services;

/** Zona de cobertura: los pedidos solo se despachan en Bogotá D.C., por localidad. */
final class BogotaLocalidades
{
    public const CIUDAD = 'Bogotá D.C.';
    public const DEPARTAMENTO = 'Bogotá D.C.';

    /** Las 20 localidades oficiales de Bogotá. */
    public const LISTA = [
        'Usaquén', 'Chapinero', 'Santa Fe', 'San Cristóbal', 'Usme',
        'Tunjuelito', 'Bosa', 'Kennedy', 'Fontibón', 'Engativá',
        'Suba', 'Barrios Unidos', 'Teusaquillo', 'Los Mártires', 'Antonio Nariño',
        'Puente Aranda', 'La Candelaria', 'Rafael Uribe Uribe', 'Ciudad Bolívar', 'Sumapaz',
    ];

    public static function isValid(string $localidad): bool
    {
        return in_array($localidad, self::LISTA, true);
    }
}
