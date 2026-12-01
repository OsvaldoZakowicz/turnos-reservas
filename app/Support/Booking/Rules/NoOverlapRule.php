<?php

declare(strict_types=1);

namespace App\Support\Booking\Rules;

use App\Contracts\Booking\AvailabilityRule;
use App\Models\Booking;
use App\Support\Booking\TimeRange;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Override;

/**
 * implementamos el contrato de disponibilidad,
 * aplicamos la regla de negocio: no se puede reservar un horario ocupado total o parcialmente
 *
 * agregar una regla nueva (horario de atencion, no reservar en el pasado, maximo de reservas por cliente)
 * es crear una clase que implemente allows() y sumarla al tag availability.rules
 * no se toca NoOverlapRule ni CheckAvailability: es el principio abierto/cerrado de SOLID,
 * abierto a extension y cerrado a modificacion.
 */
final class NoOverlapRule implements AvailabilityRule
{
    /**
     * @param  Collection<int, Booking>  $bookings
     */
    #[Override]
    public function allows(TimeRange $candidate, Collection $bookings): bool
    {
        // el candidato esta permitido si todas las reservas existentes no se pisan con el
        return $bookings->every(
            fn (Booking $booking): bool => ! $candidate->overlaps($this->rangeOf($booking)),
        );
    }

    // rango de una reserva
    private function rangeOf(Booking $booking): TimeRange
    {
        return new TimeRange(
            CarbonImmutable::instance($booking->start_time),
            CarbonImmutable::instance($booking->end_time),
        );
    }
}
