<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Booking\CheckAvailability;
use App\Actions\Booking\CreateBooking;
use App\Exceptions\Booking\SlotUnavailableException;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Service;
use App\Support\Booking\TimeRange;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final class BookingController extends Controller
{
    public function create(Request $request, Service $service, CheckAvailability $availability): Response
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        $day = CarbonImmutable::parse($validated['date'] ?? 'today')->startOfDay();

        return Inertia::render('bookings/BookingCreate', [
            'service' => $service->only(['id', 'name', 'price', 'duration_minutes']),
            'date' => $day->toDateString(),
            'slots' => array_map(
                static fn (TimeRange $slot): array => [
                    'start' => $slot->start->format('Y-m-d H:i'),
                    'label' => $slot->start->format('H:i'),
                ],
                $availability->handle($service, $day),
            ),
        ]);
    }

    public function store(
        StoreBookingRequest $request,
        Service $service,
        CreateBooking $createBooking,
    ): RedirectResponse {
        try {
            $createBooking->handle(
                $request->user(),
                $service,
                CarbonImmutable::parse($request->validated('start_time')),
                $request->validated('notes'),
            );
        } catch (SlotUnavailableException $exception) {
            // el error de dominio se muestra como error del campo en el formulario
            throw ValidationException::withMessages([
                'start_time' => $exception->getMessage(),
            ]);
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Reserva creada, queda pendiente de confirmación.',
        ]);

        return to_route('home');
    }
}
