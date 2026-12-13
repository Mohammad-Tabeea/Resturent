<?php

namespace App\Http\Controllers;

class TableController extends Controller
{
    public function index()
    {
        $tables = \App\Models\RestaurantTable::all();

        return view('food.tables', compact('tables'));
    }
}
