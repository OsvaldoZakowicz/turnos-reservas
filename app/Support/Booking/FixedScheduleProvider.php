<?php

declare(strict_types=1);

namespace App\Support\Booking;

use App\Contracts\Booking\ScheduleProvider;
use Carbon\CarbonImmutable;
use Override;

/**
 * *respuesta mas simple posible a la agenda de la barberia
 * constantes para hora de apertura, cierre y cada cuanto puede iniciar un turno
 *
 * implementamos una interfaz porque esto permite cambiar de donde vienen los horarios,
 * de forma fija en constantes o mas adelante de una clase DatabaseScheduleProvider que tome los horarios
 * de la semana desde la base de datos (cambiando el bind en AppServiceProvider)
 */
final class FixedScheduleProvider implements ScheduleProvider
{
    private const OPENING_HOUR = 9;

    private const CLOSING_HOUR = 18;

    private const STEP_MINUTES = 15;

    #[Override]
    public function windowFor(CarbonImmutable $day): TimeRange
    {
        // definimos el horario de atencion del dia
        return new TimeRange(
            $day->setTime(self::OPENING_HOUR, 0),
            $day->setTime(self::CLOSING_HOUR, 0)
        );
    }

    #[Override]
    public function stepMinutes(): int
    {
        // retornamos cada cuantos minutos podria emprezar un turno
        return self::STEP_MINUTES;
    }
}
