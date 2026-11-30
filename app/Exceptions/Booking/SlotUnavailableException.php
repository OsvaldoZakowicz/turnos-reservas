<?php

declare(strict_types=1);

namespace App\Exceptions\Booking;

use RuntimeException;

/**
 * es una excepcion de dominio con dos constructores estaticos, uno por cada motivo de rechazo
 */
final class SlotUnavailableException extends RuntimeException
{
    // se detecta que el horario ya esta ocupado
    public static function taken(): self
    {
        return new self('El horario elegido ya no está disponible.');
    }

    // no se consiguio la llave en 5 segundos del lock
    public static function busy(): self
    {
        return new self('Hay muchas reservas en curso, intentá de nuevo en unos segundos.');
    }
}
