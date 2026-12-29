<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class AnalyticsController extends Controller
{
    public function index(Request $request, AnalyticsReportService $reportService): View
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
        ]);

        $from = Carbon::parse($validated['start_date'] ?? now()->subDays(29)->toDateString())->startOfDay();
        $to = Carbon::parse($validated['end_date'] ?? now()->toDateString())->endOfDay();

        if ($from->greaterThan($to)) {
            throw ValidationException::withMessages([
                'end_date' => 'The end date must be on or after the start date.',
            ]);
        }

        $report = $reportService->build($from, $to);

        return view('admin.analytics.index', [
            'report' => $report,
            'startDate' => $from->toDateString(),
            'endDate' => $to->toDateString(),
        ]);
    }
}
