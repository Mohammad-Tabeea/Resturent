<?php

namespace App\Http\Controllers;

use App\Models\RestaurantTable;

class TableController extends Controller
{
    public function index()
    {
        $tables = RestaurantTable::query()
            ->where('is_active', true)
            ->whereDoesntHave('activeAssignment')
            ->orderBy('name')
            ->get();

        return view('food.tables', compact('tables'));
    }
}
