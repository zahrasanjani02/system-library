<x-app-layout>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">Loan Detail</h2>

                <div class="mb-6">
                    <p><strong>Member:</strong> {{ $loan->member->name ?? '-' }}</p>
                    <p><strong>Book:</strong> {{ $loan->book->title ?? '-' }}</p>
                    <p><strong>Due Date:</strong> {{ $loan->due_date }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($loan->status) }}</p>
                </div>

                <h3 class="text-lg font-semibold text-gray-700 mb-2">Fines</h3>
                @if ($loan->fines->count() > 0)
                    <table class="w-full text-sm border-t">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-3 py-2 text-left">Amount</th>
                                <th class="px-3 py-2 text-left">Description</th>
                                <th class="px-3 py-2 text-left">Status</th>
                                <th class="px-3 py-2 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($loan->fines as $fine)
                                <tr>
                                    <td class="px-3 py-2">Rp {{ number_format($fine->amount, 0, ',', '.') }}</td>
                                    <td class="px-3 py-2">{{ $fine->description }}</td>
                                    <td class="px-3 py-2">
                                        @if ($fine->paid)
                                            <span class="text-green-600 font-semibold">Paid</span>
                                        @else
                                            <span class="text-red-600 font-semibold">Unpaid</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        @if (!$fine->paid)
                                            <a href="{{ route('loans.payFine', $loan->id) }}"
                                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs">
                                                💳 Pay Fine
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500">No fines recorded.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>