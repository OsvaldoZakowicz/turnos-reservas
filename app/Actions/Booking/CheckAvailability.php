<?php

declare(strict_types=1);

namespace App\Actions\Booking;

use App\Contracts\Booking\AvailabilityRule;
use App\Contracts\Booking\ScheduleProvider;
use App\Models\Booking;
use App\Models\Service;
use App\Support\Booking\TimeRange;
use Carbon\CarbonImmutable;
use Illuminate\Container\Attributes\Tag;
use Illuminate\Support\Collection;

/**
 * * accion del dominio: ¿que horarios libres tiene un servicio en cierto dia?
 */
final class CheckAvailability
{
    /**
     * SOLID inversion de dependencias, uso la interfaz
     * tag reglas, puedo incluir mas en service provider
     *
     * @param  ScheduleProvider  $schedule  ventana del dia y paso entre horarios
     * @param  iterable<AvailabilityRule>  $rules  lista de reglas de disponibilidad
     */
    public function __construct(
        private readonly ScheduleProvider $schedule,
        #[Tag('availability.rules')] private readonly iterable $rules,
    ) {}

    /**
     * horarios libres del dia para el servicio dado
     *
     * @return list<TimeRange>
     */
    public function handle(Service $service, CarbonImmutable $day): array
    {
        // ventana del dia
        $window = $this->schedule->windowFor($day);
        // duracion del sevicio
        $duration = $service->duration_minutes;

        // una sola consulta: reservas que pueden chocar con cualquier candidato del dia
        $bookings = $this->blockingBookings(
            $window->start,
            $window->end->addMinutes($duration),
        );

        $slots = [];
        $cursor = $window->start;

        while ($cursor->lessThan($window->end)) {
            $candidate = new TimeRange($cursor, $cursor->addMinutes($duration));

            if ($this->satisfiesRules($candidate, $bookings)) {
                $slots[] = $candidate;
            }

            $cursor = $cursor->addMinutes($this->schedule->stepMinutes());
        }

        // horarios en los que puedo reservar
        return $slots;
    }

    /**
     * verificacion puntual de un inicio, pensada para CreateBooking
     */
    public function isAvailable(Service $service, CarbonImmutable $start): bool
    {
        $candidate = new TimeRange($start, $start->addMinutes($service->duration_minutes));

        return $this->satisfiesRules(
            $candidate,
            $this->blockingBookings($candidate->start, $candidate->end),
        );
    }

    /**
     * reservas con estado bloqueante que se superponen con el rango dado
     *
     * @return Collection<int, Booking>
     */
    private function blockingBookings(CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        return Booking::query()
            ->blocking()
            ->overlapping($from, $to)
            ->get();
    }

    /**
     * por cada reserva recuperada, el rango candidato debe superar las reglas de disponibilidad
     *
     * @param  Collection<int, Booking>  $bookings
     */
    private function satisfiesRules(TimeRange $candidate, Collection $bookings): bool
    {
        foreach ($this->rules as $rule) {
            if (! $rule->allows($candidate, $bookings)) {
                return false;
            }
        }

        return true;
    }
}
