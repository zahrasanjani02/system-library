<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="bg-white shadow-md sm:rounded-lg p-6 mb-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h2 class="font-semibold text-2xl text-gray-800">Daftar Denda Peminjaman</h2>
                        <p class="text-gray-600 text-sm mt-1">dan Status Pembayaran Anggota</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                        <a href="{{ route('loans.create') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow-sm text-center transition duration-100">
                            + Buat Denda Manual
                        </a>
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded">
                <p class="text-blue-800 text-sm">
                    <strong>Keterangan:</strong>daftar denda anggota yang terlambat
                    mengembalikan buku dan status pembayaran.
                </p>
            </div>

            <!-- Success Alert -->
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-md">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">✓</span>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Dashboard Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded-lg shadow-md border-l-4 border-red-500">
                    <p class="text-gray-600 text-sm font-medium">Total Denda</p>
                    <p class="text-2xl font-bold text-red-600">Rp 2.500.000</p>
                    <p class="text-gray-500 text-xs mt-1">20 transaksi</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-md border-l-4 border-green-500">
                    <p class="text-gray-600 text-sm font-medium">Sudah Dibayar</p>
                    <p class="text-2xl font-bold text-green-600">Rp 1.500.000</p>
                    <p class="text-gray-500 text-xs mt-1">12 transaksi</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-md border-l-4 border-yellow-500">
                    <p class="text-gray-600 text-sm font-medium">Belum Dibayar</p>
                    <p class="text-2xl font-bold text-yellow-600">Rp 1.000.000</p>
                    <p class="text-gray-500 text-xs mt-1">8 transaksi</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-md border-l-4 border-blue-500">
                    <p class="text-gray-600 text-sm font-medium">Sedang Diproses</p>
                    <p class="text-2xl font-bold text-blue-600">Rp 500.000</p>
                    <p class="text-gray-500 text-xs mt-1">3 transaksi</p>
                </div>
            </div>

            <!-- Table Section -->
            @if ($finePayments->count() > 0)
                <div class="bg-white shadow-lg rounded-lg overflow-hidden border border-gray-100">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr class="text-gray-700 text-sm font-semibold">
                                    <th class="px-6 py-4 text-left">No</th>
                                    <th class="px-6 py-4 text-left">Anggota</th>
                                    <th class="px-6 py-4 text-left">Judul Buku</th>
                                    <th class="px-6 py-4 text-left">Tgl Peminjaman</th>
                                    <th class="px-6 py-4 text-left">Jatuh Tempo</th>
                                    <th class="px-6 py-4 text-left">Total Denda</th>
                                    <th class="px-6 py-4 text-left">Pembayaran</th>
                                    <th class="px-6 py-4 text-left">Status</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($finePayments as $index => $fine)
                                    <tr class="hover:bg-gray-50 transition duration-100">
                                        <td class="px-6 py-4 text-gray-800 font-medium">
                                            {{ $finePayments->firstItem() + $index }}
                                        </td>
                                        <!-- Kolom Anggota dengan Avatar -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="flex-shrink-0">
                                                    <div
                                                        class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-semibold text-sm shadow-sm">
                                                        {{ strtoupper(substr($fine->member->name ?? '-', 0, 1)) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <p class="font-medium text-gray-900">{{ $fine->member->name ?? '-' }}</p>
                                                    <p class="text-gray-500 text-xs">{{ $fine->member->email ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-gray-700 font-medium">
                                            {{ $fine->bookLoan->bookItem->book->title ?? 'Tidak Diketahui' }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-700 text-sm">
                                            {{ optional($fine->bookLoan->loan_date)->format('d M Y') ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-700 text-sm">
                                            {{ optional($fine->bookLoan->due_date)->format('d M Y') ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-700 font-semibold">
                                            Rp {{ number_format($fine->fine_amount, 0, ',', '.') }}
                                        </td>
                                        <!-- Kolom Metode Pembayaran -->
                                        <td class="px-6 py-4">
                                            @if ($fine->payment_method)
                                                <span
                                                    class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                                    {{ $fine->payment_method }}
                                                </span>
                                            @else
                                                <span class="text-gray-500 text-sm">-</span>
                                            @endif
                                        </td>
                                        <!-- Kolom Status -->
                                        <td class="px-6 py-4">
                                            @php
                                                $statusConfig = [
                                                    'PENDING' => ['color' => 'bg-yellow-100 text-yellow-800', 'label' => 'Menunggu Bayar'],
                                                    'PROCESSING' => ['color' => 'bg-blue-100 text-blue-800', 'label' => 'Sedang Diproses'],
                                                    'COMPLETED' => ['color' => 'bg-green-100 text-green-800', 'label' => 'Lunas'],
                                                    'FAILED' => ['color' => 'bg-red-100 text-red-800', 'label' => 'Gagal'],
                                                    'CANCELLED' => ['color' => 'bg-gray-100 text-gray-700', 'label' => 'Dibatalkan'],
                                                ];
                                                $config = $statusConfig[$fine->status] ?? ['color' => 'bg-gray-100 text-gray-700', 'label' => $fine->status];
                                            @endphp
                                            <span
                                                class="inline-block px-3 py-1 text-xs font-semibold rounded-full {{ $config['color'] }}">
                                                ● {{ $config['label'] }}
                                            </span>
                                        </td>
                                        <!-- Kolom Aksi -->
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center items-center gap-2 flex-wrap">
                                                <a href="{{ route('finePayments.show', $fine) }}"
                                                    class="inline-flex items-center justify-center bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-2 rounded transition duration-100"
                                                    title="Lihat Detail">
                                                    👁️
                                                </a>
                                                @if ($fine->status === 'PENDING')
                                                    <a href="{{ route('finePayments.generate', $fine) }}"
                                                        class="inline-flex items-center justify-center bg-green-500 hover:bg-green-600 text-white text-xs font-semibold px-3 py-2 rounded transition duration-100"
                                                        title="Generate Payment">
                                                        💳
                                                    </a>
                                                @endif
                                                <a href="{{ route('finePayments.edit', $fine) }}"
                                                    class="inline-flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-semibold px-3 py-2 rounded transition duration-100"
                                                    title="Edit">
                                                    ✏️
                                                </a>
                                                <form action="{{ route('finePayments.destroy', $fine) }}" method="POST"
                                                    class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Hapus denda ini?')"
                                                        class="inline-flex items-center justify-center bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-2 rounded transition duration-100"
                                                        title="Hapus">
                                                        🗑️
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                        {{ $finePayments->links() }}
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white shadow-md rounded-lg p-12 text-center border border-gray-100">
                    <div class="text-gray-500 mb-4">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Belum Ada Denda</h3>
                    <p class="text-gray-600 mb-6">Semua anggota telah membayar denda mereka atau tidak ada yang terlambat.
                    </p>
                    <a href="{{ route('finePayments.create') }}"
                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded shadow-sm transition duration-100">
                        + Buat Denda Manual
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>