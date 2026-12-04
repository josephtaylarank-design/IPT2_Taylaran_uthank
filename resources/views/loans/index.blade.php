<x-layouts.app title="Loans">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loans</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}
            </p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Loan directory</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Debtor Name</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Type</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Terms</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Principal</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($loans as $loan)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <th scope="row" class="px-5 py-4 font-medium">
                                <a href="{{ route('loans.show', $loan) }}" class="text-teal-700 hover:underline dark:text-teal-300">
                                    {{ $loan->id }}
                                </a>
                            </th>
                            <td class="px-5 py-4">
                                <a href="{{ route('debtor.show', $loan->debtor) }}" class="font-semibold hover:text-teal-700 dark:hover:text-teal-300">
                                    {{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}
                                </a>
                            </td>
                            <td class="px-5 py-4">{{ ucfirst($loan->type) }}</td>
                            <td class="px-5 py-4">{{ $loan->terms }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('loans.show', $loan) }}"
                                    aria-label="View loan {{ $loan->id }}"
                                    class="inline-flex items-center rounded-lg bg-teal-700 px-3 py-2 text-sm font-semibold text-white hover:bg-teal-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 dark:bg-teal-600 dark:hover:bg-teal-500">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No loans to display.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $loans->links() }}
    </div>
</x-layouts.app>
