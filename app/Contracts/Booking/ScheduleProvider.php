<?php

declare(strict_types=1);

namespace App\Contracts\Booking;

use App\Support\Booking\TimeRange;
use Carbon\CarbonImmutable;

/**
 * con esta interfaz respondemos a dos preguntas sobre la agenda de la barberia:
 * - windowFor($day) ¿en que rango del dia pueden empezar los turnos?, retorna un TimeRange
 * - stepMinutes() ¿cada cuantos minutos hay un inicio posible?, ejemplo 15 minutos
 */
interface ScheduleProvider
{
    public function windowFor(CarbonImmutable $day): TimeRange;

    // util para definir una grilla de horas en las que un turno puede empezar
    public function stepMinutes(): int;
}
