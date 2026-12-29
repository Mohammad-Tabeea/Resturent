<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRestaurantTableRequest;
use App\Http\Requests\UpdateRestaurantTableRequest;
use App\Models\RestaurantTable;
use App\Services\TableManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TableManagementController extends Controller
{
    public function index(): View
    {
        $tables = RestaurantTable::query()
            ->with([
                'activeAssignment.order',
                'reservations' => fn ($query) => $query
                    ->where('status', 'confirmed')
                    ->where('ends_at', '>', now())
                    ->orderBy('starts_at'),
            ])
            ->orderBy('name')
            ->get();

        return view('admin.tables.index', compact('tables'));
    }

    public function store(
        StoreRestaurantTableRequest $request,
        TableManagementService $service
    ): RedirectResponse {
        $service->create($request->validated());

        return back()->with('success', 'Restaurant table created successfully.');
    }

    public function update(
        UpdateRestaurantTableRequest $request,
        RestaurantTable $table,
        TableManagementService $service
    ): RedirectResponse {
        $service->update($table, $request->validated());

        return back()->with('success', 'Restaurant table updated successfully.');
    }
}
