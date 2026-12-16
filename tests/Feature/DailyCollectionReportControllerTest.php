<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DailyCollectionReportControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    private int $receiptNumber = 800_000_000;

    public function test_report_shows_only_payments_from_the_selected_date_and_their_allocations(): void
    {
        $this->withoutVite();

        $virgilioLoanId = $this->insertLoan($this->insertDebtor('Virgilio', 'Asotigue'));
        $augustScheduleId = $this->insertSchedule($virgilioLoanId, '2026-08-01', '1200.00', '0.00');
        $septemberScheduleId = $this->insertSchedule($virgilioLoanId, '2026-09-01', '1200.00', '0.00');
        $octoberScheduleId = $this->insertSchedule($virgilioLoanId, '2026-10-01', '1200.00', '600.00');
        $virgilioPaymentId = $this->insertPayment('2026-10-14 09:10:00', 'Virgilio Asotigue', '3000.00');
        $this->insertAllocation($virgilioPaymentId, $augustScheduleId, '1200.00');
        $this->insertAllocation($virgilioPaymentId, $septemberScheduleId, '1200.00');
        $this->insertAllocation($virgilioPaymentId, $octoberScheduleId, '600.00');

        $rebeccaLoanId = $this->insertLoan($this->insertDebtor('Rebecca', 'Malmis'));
        $rebeccaScheduleId = $this->insertSchedule($rebeccaLoanId, '2026-10-01', '1200.00', '0.00');
        $rebeccaPaymentId = $this->insertPayment('2026-10-14 10:12:00', 'Rebecca Malmis', '1200.00');
        $this->insertAllocation($rebeccaPaymentId, $rebeccaScheduleId, '1200.00');
        $this->insertPayment('2026-10-13 12:00:00', 'Payment from another date', '500.00');
        $this->insertPayment('2026-10-15 00:00:00', 'Payment from the next date', '100.00');

        $response = $this->get(route('reports.daily_collection', ['date' => '2026-10-14']));

        $response->assertOk()
            ->assertViewIs('reports.daily-collection')
            ->assertSeeText('TIME')
            ->assertSeeText('DEBTOR NAME')
            ->assertSeeText('AMOUNT')
            ->assertSeeText('PAYMENT ALLOCATION')
            ->assertSeeText('9:10 AM')
            ->assertSeeText('Virgilio Asotigue')
            ->assertSeeText('3,000.00')
            ->assertSeeText('Aug 2026')
            ->assertSeeText('Sep 2026')
            ->assertSeeText('Oct 2026')
            ->assertSeeText('Bal: 0.00')
            ->assertSeeText('Bal: 600.00')
            ->assertSeeText('10:12 AM')
            ->assertSeeText('Rebecca Malmis')
            ->assertSeeText('1,200.00')
            ->assertDontSeeText('Payment from another date')
            ->assertDontSeeText('Payment from the next date')
            ->assertSeeTextInOrder(['9:10 AM', '10:12 AM'])
            ->assertSeeTextInOrder(['Aug 2026', 'Sep 2026', 'Oct 2026']);
    }

    public function test_report_shows_the_date_picker_before_a_date_is_selected(): void
    {
        $this->withoutVite();

        $this->get(route('reports.daily_collection'))
            ->assertOk()
            ->assertViewIs('reports.daily-collection')
            ->assertSee('type="date"', false)
            ->assertSee('name="date"', false)
            ->assertSeeText('Generate');
    }

    public function test_report_shows_an_empty_state_when_no_payments_match_the_selected_date(): void
    {
        $this->withoutVite();

        $this->get(route('reports.daily_collection', ['date' => '2026-10-14']))
            ->assertOk()
            ->assertSeeText('No payments were received on this date.');
    }

    public function test_report_rejects_an_invalid_date_with_a_validation_message(): void
    {
        $this->get(route('reports.daily_collection', ['date' => '2026-02-31']))
            ->assertInvalid(['date' => 'Choose a valid report date.']);
    }

    public function test_report_escapes_payor_names(): void
    {
        $this->withoutVite();

        $loanId = $this->insertLoan($this->insertDebtor('Escaped', 'Name'));
        $scheduleId = $this->insertSchedule($loanId, '2026-10-01', '100.00', '0.00');
        $paymentId = $this->insertPayment('2026-10-14 09:10:00', '<script>alert(1)</script>', '100.00');
        $this->insertAllocation($paymentId, $scheduleId, '100.00');

        $response = $this->get(route('reports.daily_collection', ['date' => '2026-10-14']));
        $content = $response->getContent();

        $response->assertOk();
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $content);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $content);
    }

    private function insertDebtor(string $firstName, string $lastName): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => $firstName,
            'lname' => $lastName,
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => strtolower($firstName.'.'.$lastName).'@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Reference Person',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId): int
    {
        return DB::table('loans')->insertGetId([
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
    }

    private function insertSchedule(int $loanId, string $date, string $payable, string $balance): int
    {
        return DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => $date,
            'payable' => $payable,
            'principal' => $payable,
            'interest' => '0.00',
            'balance' => $balance,
        ]);
    }

    private function insertPayment(string $paidAt, string $payor, string $amount): int
    {
        return DB::table('payments')->insertGetId([
            'receipt_no' => ++$this->receiptNumber,
            'paid_at' => $paidAt,
            'method' => 'cash',
            'amount' => $amount,
            'payor' => $payor,
        ]);
    }

    private function insertAllocation(int $paymentId, int $scheduleId, string $amount): void
    {
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => $amount,
            'principal' => $amount,
            'interest' => '0.00',
        ]);
    }
}
