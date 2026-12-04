<x-layouts.app title="Debtors">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($debtors->total()) }} {{ Str::plural('debtor', $debtors->total()) }}
            </p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Debtor directory</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Name</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Address</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Phone</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Credit Limit</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($debtors as $debtor)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <th scope="row" class="px-5 py-4">{{ $debtor->id }}</th>
                            <td class="px-5 py-4 font-semibold">
                                <a href="{{ route('debtor.show', $debtor) }}" class="hover:text-teal-700 dark:hover:text-teal-300">
                                    {{ $debtor->lname }}, {{ $debtor->fname }}
                                </a>
                            </td>
                            <td class="px-5 py-4">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</td>
                            <td class="px-5 py-4">{{ $debtor->cell_no }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($debtor->credit_limit, 2) }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('debtor.show', $debtor) }}"
                                    aria-label="View debtor {{ $debtor->id }}"
                                    class="inline-flex items-center rounded-lg bg-teal-700 px-3 py-2 text-sm font-semibold text-white hover:bg-teal-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 dark:bg-teal-600 dark:hover:bg-teal-500">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No debtors to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $debtors->links() }}
    </div>
</x-layouts.app>
