<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    public function create(array $data, User $createdBy): Reservation
    {
        return DB::transaction(function () use ($data, $createdBy) {
            $table = RestaurantTable::query()
                ->lockForUpdate()
                ->findOrFail($data['restaurant_table_id']);

            $startsAt = Carbon::parse($data['starts_at']);
            $endsAt = Carbon::parse($data['ends_at']);

            if (!$table->is_active) {
                throw ValidationException::withMessages([
                    'restaurant_table_id' => 'This table is currently inactive.',
                ]);
            }

            if ((int) $data['party_size'] > $table->capacity) {
                throw ValidationException::withMessages([
                    'party_size' => 'The selected table does not have enough seats.',
                ]);
            }

            if ($startsAt->lessThan(now()) || $endsAt->lessThanOrEqualTo($startsAt)) {
                throw ValidationException::withMessages([
                    'starts_at' => 'Choose a future reservation interval with a valid end time.',
                ]);
            }

            $overlapExists = Reservation::query()
                ->where('restaurant_table_id', $table->id)
                ->where('status', 'confirmed')
                ->where('starts_at', '<', $endsAt)
                ->where('ends_at', '>', $startsAt)
                ->exists();

            if ($overlapExists) {
                throw ValidationException::withMessages([
                    'starts_at' => 'This table already has a confirmed reservation during that time.',
                ]);
            }

            $reservation = Reservation::create([
                'restaurant_table_id' => $table->id,
                'guest_name' => $data['guest_name'],
                'guest_phone' => $data['guest_phone'],
                'party_size' => $data['party_size'],
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'status' => 'confirmed',
                'created_by' => $createdBy->id,
            ]);

            return $reservation->load(['table', 'creator']);
        }, 3);
    }

    public function cancel(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            $lockedReservation = Reservation::query()
                ->lockForUpdate()
                ->findOrFail($reservation->id);

            if ($lockedReservation->status !== 'confirmed') {
                throw ValidationException::withMessages([
                    'reservation' => 'Only confirmed reservations can be cancelled.',
                ]);
            }

            $lockedReservation->update(['status' => 'cancelled']);

            return $lockedReservation->fresh(['table', 'creator']);
        }, 3);
    }
}
