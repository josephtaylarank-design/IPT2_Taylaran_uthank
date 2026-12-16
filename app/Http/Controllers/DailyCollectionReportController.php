<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DailyCollectionReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate(
            ['date' => ['sometimes', 'required', 'date_format:Y-m-d']],
            ['date.date_format' => 'Choose a valid report date.'],
        );

        $selectedDate = $validated['date'] ?? null;
        $payments = null;

        if ($selectedDate !== null) {
            $startOfDay = CarbonImmutable::parse($selectedDate)->startOfDay();

            $payments = Payment::query()
                ->with([
                    'paidPaymentSchedules' => fn ($query) => $query->orderBy('id'),
                    'paidPaymentSchedules.paymentSchedule',
                ])
                ->where('paid_at', '>=', $startOfDay)
                ->where('paid_at', '<', $startOfDay->addDay())
                ->orderBy('paid_at')
                ->orderBy('id')
                ->get();
        }

        return view('reports.daily-collection', [
            'selectedDate' => $selectedDate,
            'payments' => $payments,
        ]);
    }
}
