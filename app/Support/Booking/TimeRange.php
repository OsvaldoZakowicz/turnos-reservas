<?php

declare(strict_types=1);

namespace App\Support\Booking;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

/**
 * * representa un tramo de tiempo con un inicio y un fin
 * es un objeto con valor readonly, no se modifica una vez creado,
 * el contructor rechaza rangos donde el fin no sea posterior al inicio
 */
final readonly class TimeRange
{
    public function __construct(
        public CarbonImmutable $start,
        public CarbonImmutable $end
    ) {
        if ($end->lessThanOrEqualTo($start)) {
            throw new InvalidArgumentException("El fin debe ser posterior al inicio");
        }
    }

    /**
     * *verificar si otro rango pisa el actual
     * *esto mismo se aplica en el scoope 'overlapping' en el modelo Booking
     * dos rangos se pisan cuando cada uno empieza antes de que el otro termine
     */
    public function overlaps(self $other): bool
    {
        return $this->start->lessThan($other->end)
            && $this->end->greaterThan($other->start);
    }
}
