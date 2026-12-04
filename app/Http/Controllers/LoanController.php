<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::query()
            ->with('debtor')
            ->orderByDesc('id')
            ->paginate(25);

        return view('loans.index', ['loans' => $loans]);
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor');

        $payments = Payment::query()
            ->whereHas('paidPaymentSchedules.paymentSchedule', fn ($query) => $query->where('loan_id', $loan->id))
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->get();

        return view('loans.show', [
            'loan' => $loan,
            'payments' => $payments,
        ]);
    }
}
