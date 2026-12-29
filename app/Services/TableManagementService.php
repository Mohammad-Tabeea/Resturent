<?php

namespace App\Services;

use App\Models\RestaurantTable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TableManagementService
{
    public function create(array $data): RestaurantTable
    {
        return DB::transaction(fn () => RestaurantTable::create([
            'name' => $data['name'],
            'capacity' => $data['capacity'],
            'is_active' => true,
        ]));
    }

    public function update(RestaurantTable $table, array $data): RestaurantTable
    {
        return DB::transaction(function () use ($table, $data) {
            $lockedTable = RestaurantTable::query()->lockForUpdate()->findOrFail($table->id);

            $upcomingReservations = $lockedTable->reservations()
                ->where('status', 'confirmed')
                ->where('ends_at', '>', now());

            if (!$data['is_active'] && $lockedTable->activeAssignment()->exists()) {
                throw ValidationException::withMessages([
                    'is_active' => 'An occupied table cannot be deactivated.',
                ]);
            }

            if (!$data['is_active'] && (clone $upcomingReservations)->exists()) {
                throw ValidationException::withMessages([
                    'is_active' => 'A table with upcoming confirmed reservations cannot be deactivated.',
                ]);
            }

            $largestReservedParty = (clone $upcomingReservations)->max('party_size');
            if ($largestReservedParty && (int) $data['capacity'] < (int) $largestReservedParty) {
                throw ValidationException::withMessages([
                    'capacity' => 'Capacity cannot be lower than a confirmed upcoming reservation.',
                ]);
            }

            $lockedTable->update([
                'name' => $data['name'],
                'capacity' => $data['capacity'],
                'is_active' => (bool) $data['is_active'],
            ]);

            return $lockedTable->fresh();
        }, 3);
    }
}
