<x-app-layout>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white shadow-md sm:rounded-lg p-6 mb-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="font-semibold text-2xl text-gray-800">Detail Denda Peminjaman</h2>
                        <p class="text-gray-600 text-sm mt-1">No. Transaksi:
                            {{ $finePayment->midtrans_order_id ?? 'Manual' }}</p>
                    </div>
                    <a href="{{ route('finePayments.index') }}"
                        class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded transition">
                        ← Kembali
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column: Detail Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Anggota Info -->
                    <div class="bg-white shadow-md rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Anggota</h3>
                        <div class="flex items-center gap-4 mb-4">
                            <div
                                class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-semibold">
                                {{ strtoupper(substr($finePayment->member->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $finePayment->member->name }}</p>
                                <p class="text-sm text-gray-600">{{ $finePayment->member->email }}</p>
                            </div>
                        </div>
                        <p class="text-sm"><strong>Telepon:</strong> {{ $finePayment->member->phone }}</p>
                        <p class="text-sm"><strong>Tipe Member:</strong>
                            {{ $finePayment->member->membershipType->name ?? '-' }}</p>
                    </div>

                    <!-- Buku Info -->
                    @if ($finePayment->bookLoan)
                        <div class="bg-white shadow-md rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Buku</h3>
                            <p class="text-sm mb-2"><strong>Judul:</strong>
                                {{ $finePayment->bookLoan->bookItem->book->title ?? '-' }}</p>
                            <p class="text-sm mb-2"><strong>Tgl Peminjaman:</strong>
                                {{ optional($finePayment->bookLoan->loan_date)->format('d M Y H:i') ?? '-' }}</p>
                            <p class="text-sm mb-2"><strong>Jatuh Tempo:</strong>
                                {{ optional($finePayment->bookLoan->due_date)->format('d M Y H:i') ?? '-' }}</p>
                            <p class="text-sm"><strong>Tgl Pengembalian:</strong>
                                {{ optional($finePayment->bookLoan->return_date)->format('d M Y H:i') ?? 'Belum Dikembalikan' }}
                            </p>
                        </div>
                    @endif

                    <!-- Denda Details -->
                    <div class="bg-white shadow-md rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Detail Denda</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-700">Jumlah Denda:</span>
                                <span class="font-semibold text-red-600">Rp
                                    {{ number_format($finePayment->fine_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Status:</span>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                    @if($finePayment->status === 'COMPLETED') bg-green-100 text-green-800
                                    @elseif($finePayment->status === 'PENDING') bg-yellow-100 text-yellow-800
                                    @elseif($finePayment->status === 'PROCESSING') bg-blue-100 text-blue-800
                                    @elseif($finePayment->status === 'FAILED') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-700
                                    @endif">
                                    {{ $finePayment->status }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Metode Pembayaran:</span>
                                <span>{{ $finePayment->payment_method ?? '-' }}</span>
                            </div>
                            @if ($finePayment->paid_at)
                                <div class="flex justify-between">
                                    <span class="text-gray-700">Tgl Pembayaran:</span>
                                    <span>{{ $finePayment->paid_at->format('d M Y H:i') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column: Actions -->
                <div class="space-y-4">
                    @if ($finePayment->status === 'PENDING')
                        <a href="{{ route('finePayments.generate', $finePayment) }}"
                            class="w-full px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded text-center transition">
                            💳 Generate Payment
                        </a>
                    @endif

                    <a href="{{ route('finePayments.edit', $finePayment) }}"
                        class="w-full px-4 py-3 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded text-center transition">
                        ✏️ Edit
                    </a>

                    <form action="{{ route('finePayments.destroy', $finePayment) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus denda ini?')"
                            class="w-full px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded transition">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>