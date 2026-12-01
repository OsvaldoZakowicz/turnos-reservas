<?php

declare(strict_types=1);

namespace App\Actions\Booking;

use App\Enums\BookingStatus;
use App\Exceptions\Booking\SlotUnavailableException;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * * ¿puedo crear esta reserva sin que choque con otra?
 * CheckAvailability le muestra horarios libres al cliente,
 * pero esa información envejece en segundos. Si dos clientes eligen el mismo horario casi a la vez,
 * ambos lo ven libre y ambos intentan reservarlo.
 *
 * Solucion en 3 capas, de afuera hacia adentro:
 * - un lock sobre la agenda, solo una peticion a la vez tiene acceso
 * - transaccion de BD, la creacion es atomica
 * - verificacion de disponibilidad final isAvailable()
 */
final class CreateBooking
{
    // un solo barbero: la agenda completa es el recurso a proteger
    private const LOCK_KEY = 'bookings:agenda';

    private const LOCK_SECONDS = 10;

    private const LOCK_WAIT_SECONDS = 5;

    public function __construct(
        private readonly CheckAvailability $availability,
    ) {}

    public function handle(
        User $user,
        Service $service,
        CarbonImmutable $start,
        ?string $notes = null,
    ): Booking {
        try {
            // el lock envuelve la transaccion: se libera despues del commit
            return Cache::lock(self::LOCK_KEY, self::LOCK_SECONDS)->block(
                self::LOCK_WAIT_SECONDS,
                fn (): Booking => $this->create($user, $service, $start, $notes),
            );
        } catch (LockTimeoutException) {
            throw SlotUnavailableException::busy();
        }
    }

    /**
     * creamos una reserva
     * usamos una transaccion
     */
    private function create(
        User $user,
        Service $service,
        CarbonImmutable $start,
        ?string $notes,
    ): Booking {
        return DB::transaction(function () use ($user, $service, $start, $notes): Booking {
            // verificamos disponibilidad, ya con la agenda bloqueada
            if (! $this->availability->isAvailable($service, $start)) {
                throw SlotUnavailableException::taken();
            }

            return Booking::create([
                'user_id' => $user->id,
                'service_id' => $service->id,
                'start_time' => $start,
                'end_time' => $start->addMinutes($service->duration_minutes),
                'status' => BookingStatus::Pending,
                'notes' => $notes,
            ]);
        });
    }
}
