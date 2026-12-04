<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DebtorControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_debtors_and_find_the_view_link(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $response = $this->get('/debtor');

        $response->assertOk()
            ->assertSeeText('Reyes, Ana')
            ->assertSeeText('Address')
            ->assertSeeText('Phone')
            ->assertSeeText('Credit Limit')
            ->assertSeeText('View')
            ->assertSee(route('debtor.show', $debtorId));
    }

    public function test_guests_see_an_empty_state_when_there_are_no_debtors(): void
    {
        $this->withoutVite();

        $this->get('/debtor')
            ->assertOk()
            ->assertSeeText('No debtors to display.');
    }

    public function test_debtor_page_shows_details_and_related_loans(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $response = $this->get(route('debtor.show', $debtorId));

        $response->assertOk()
            ->assertViewIs('debtors.show')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Poblacion, Dauis, Bohol')
            ->assertSeeText('30,000.00')
            ->assertSeeText('Monthly')
            ->assertSeeText('25,000.00')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_the_view_page_returns_not_found_for_a_missing_debtor(): void
    {
        $this->get('/debtor/1')->assertNotFound();
    }

    public function test_guests_can_browse_loans_and_open_a_loan(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $this->get('/loans')
            ->assertOk()
            ->assertSeeText('Debtor Name')
            ->assertSeeText('Monthly')
            ->assertSeeText('25,000.00')
            ->assertSeeText('View')
            ->assertSee(route('loans.show', $loanId));

        $this->get(route('loans.show', $loanId))
            ->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('Loan #'.$loanId)
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('No payments recorded for this loan.');
    }

    public function test_loan_page_lists_payments_allocated_to_that_loan_once(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $scheduleId = DB::table('payment_schedules')->where('loan_id', $loanId)->value('id');
        $secondScheduleId = DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => '2026-12-15',
            'payable' => 1000,
            'principal' => 900,
            'interest' => 100,
        ]);
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 800000001,
            'paid_at' => '2026-11-30 12:00:00',
            'method' => 'cash',
            'amount' => 2000,
            'payor' => 'Ana Reyes',
        ]);

        foreach ([$scheduleId, $secondScheduleId] as $paymentScheduleId) {
            DB::table('paid_payment_schedules')->insert([
                'payment_id' => $paymentId,
                'payment_schedule_id' => $paymentScheduleId,
                'amount' => 1000,
                'principal' => 900,
                'interest' => 100,
            ]);
        }

        $response = $this->get(route('loans.show', $loanId));

        $response->assertOk()
            ->assertSeeText('Nov 30, 2026')
            ->assertSeeText('800000001')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('2,000.00');
        $this->assertSame(1, substr_count($response->getContent(), '800000001'));
    }

    public function test_the_loan_page_returns_not_found_for_a_missing_loan(): void
    {
        $this->get('/loans/1')->assertNotFound();
    }

    private function insertDebtor(): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId): int
    {
        $loanId = DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => 25000,
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);

        DB::table('payment_schedules')->insert([
            'loan_id' => $loanId,
            'date' => '2026-11-01',
            'payable' => 1000,
            'principal' => 900,
            'interest' => 100,
        ]);

        return $loanId;
    }
}
