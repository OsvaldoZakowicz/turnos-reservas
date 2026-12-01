<?php

declare(strict_types=1);

namespace App\Contracts\Booking;

use App\Models\Booking;
use App\Support\Booking\TimeRange;
use Illuminate\Support\Collection;

/**
 * interfaz con la que buscamos responder:
 * ¿este horario candidato se puede reservar?
 */
interface AvailabilityRule
{
    /**
     * indica si el rango candidato puede reservarse
     *
     * @param  TimeRange  $candidate  el rango que se esta evaluando, ejemplo 10:00 a 10:45
     * @param  Collection<int, Booking>  $bookings  reservas que ocupan la agenda
     * @return bool true si la regla lo permite
     */
    public function allows(TimeRange $candidate, Collection $bookings): bool;
}
