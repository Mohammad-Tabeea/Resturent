<?php

namespace App\Http\Controllers;

use App\Models\DeliveryAssignment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return view('dashboard.admin');
        }

        if ($user->hasRole('manager')) {
            return view('dashboard.manager');
        }

        if ($user->hasRole('chef')) {
            return redirect()->route('kitchen.index');
        }

        if ($user->hasRole('delivery')) {
            $activeAssignments = DeliveryAssignment::query()
                ->with(['order.user', 'order.items'])
                ->where('courier_user_id', $user->id)
                ->whereHas('order', fn ($query) => $query->whereIn('status', ['ready', 'out_for_delivery']))
                ->orderBy('assigned_at')
                ->get();

            $completedAssignments = DeliveryAssignment::query()
                ->with(['order.user'])
                ->where('courier_user_id', $user->id)
                ->whereHas('order', fn ($query) => $query->whereIn('status', ['delivered', 'completed']))
                ->latest('updated_at')
                ->limit(30)
                ->get();

            return view('dashboard.delivery', compact('activeAssignments', 'completedAssignments'));
        }

        if ($user->hasAnyRole(['waiter', 'cashier'])) {
            return redirect()->route('service-desk.index');
        }

        if ($user->hasRole('accountant')) {
            return view('dashboard.accountant');
        }

        return redirect()->route('home');
    }
}
