<x-layouts.app title="Daily Collection Report">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Daily Collection Report</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                View payments received on a selected date and how each payment was allocated.
            </p>
        </div>

        <form method="GET" action="{{ route('reports.daily_collection') }}"
            class="flex flex-col gap-4 rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900 sm:flex-row sm:items-end">
            <div class="flex flex-col gap-2">
                <label for="date" class="text-sm font-semibold">Report date</label>
                <input id="date" name="date" type="date" value="{{ old('date', $selectedDate) }}" required
                    aria-invalid="{{ $errors->has('date') ? 'true' : 'false' }}"
                    class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 dark:border-stone-700 dark:bg-stone-950 dark:text-stone-100">
                @error('date')
                    <p class="text-sm text-rose-700 dark:text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="inline-flex items-center justify-center rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 dark:bg-teal-600 dark:hover:bg-teal-500">
                Generate
            </button>
        </form>

        @if ($selectedDate !== null)
            <section class="flex flex-col gap-4">
                <h2 class="text-xl font-semibold">
                    Collections for {{ \Illuminate\Support\Carbon::parse($selectedDate)->format('F j, Y') }}
                </h2>

                <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                    <table class="w-full whitespace-nowrap text-left text-sm">
                        <caption class="sr-only">Payments received on {{ $selectedDate }}</caption>
                        <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold">TIME</th>
                                <th scope="col" class="px-5 py-3 font-semibold">DEBTOR NAME</th>
                                <th scope="col" class="px-5 py-3 text-right font-semibold">AMOUNT</th>
                                <th scope="col" class="px-5 py-3 font-semibold">PAYMENT ALLOCATION</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                            @forelse ($payments as $payment)
                                <tr class="align-top hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                    <td class="px-5 py-4 tabular-nums">
                                        {{ \Illuminate\Support\Carbon::parse($payment->paid_at)->format('g:i A') }}
                                    </td>
                                    <td class="px-5 py-4 font-medium">{{ $payment->payor }}</td>
                                    <td class="px-5 py-4 text-right tabular-nums">
                                        {{ number_format((float) $payment->amount, 2) }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex flex-col gap-1">
                                            @forelse ($payment->paidPaymentSchedules as $allocation)
                                                <div>
                                                    {{ \Illuminate\Support\Carbon::parse($allocation->paymentSchedule->date)->format('M Y') }}
                                                    {{ number_format((float) $allocation->amount, 2) }}
                                                    Bal:
                                                    @if ($allocation->paymentSchedule->balance === null)
                                                        Not recorded
                                                    @else
                                                        {{ number_format((float) $allocation->paymentSchedule->balance, 2) }}
                                                    @endif
                                                </div>
                                            @empty
                                                <span class="text-stone-600 dark:text-stone-400">No payment allocation recorded.</span>
                                            @endforelse
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                        No payments were received on this date.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
