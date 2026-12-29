<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(): View
    {
        $tables = RestaurantTable::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $reservations = Reservation::query()
            ->with(['table', 'creator'])
            ->orderByDesc('starts_at')
            ->limit(100)
            ->get();

        return view('admin.reservations.index', compact('tables', 'reservations'));
    }

    public function store(
        StoreReservationRequest $request,
        ReservationService $service
    ): RedirectResponse {
        $service->create($request->validated(), $request->user());

        return back()->with('success', 'Reservation confirmed successfully.');
    }

    public function cancel(
        Reservation $reservation,
        ReservationService $service
    ): RedirectResponse {
        $service->cancel($reservation);

        return back()->with('success', 'Reservation cancelled. The time slot is available again.');
    }
}
