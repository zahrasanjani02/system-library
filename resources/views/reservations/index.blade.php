<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="bg-white shadow-md sm:rounded-lg p-6 mb-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h2 class="font-semibold text-2xl text-gray-800">Daftar Reservasi Buku</h2>
                        <p class="text-gray-600 text-sm mt-1">Kelola semua permintaan reservasi buku oleh anggota</p>
                    </div>
                    @can('reservation.create.reservations')
                        <a href="{{ route('reservations.create') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow-sm transition duration-100">
                            + Buat Reservasi
                        </a>
                    @endcan
                </div>
            </div>

            <!-- Notifikasi -->
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-md">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">✓</span>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Tabel -->
            @if ($reservations->count() > 0)
                <div class="bg-white shadow-lg rounded-lg overflow-hidden border border-gray-100">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr class="text-gray-700 text-sm font-semibold">
                                    <th class="px-6 py-4 text-left">Anggota</th>
                                    <th class="px-6 py-4 text-left">Judul Buku</th>
                                    <th class="px-6 py-4 text-left">Status</th>
                                    <th class="px-6 py-4 text-left">Tanggal Reservasi</th>
                                    <th class="px-6 py-4 text-left">Kedaluwarsa</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($reservations as $reservation)
                                    <tr class="hover:bg-gray-50 transition duration-100">
                                        <!-- Kolom Anggota -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-semibold text-sm shadow-sm">
                                                    {{ strtoupper(substr($reservation->member->name ?? '-', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <p class="font-medium text-gray-900">
                                                        {{ $reservation->member->name ?? '-' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Kolom Buku -->
                                        <td class="px-6 py-4 text-gray-700 font-medium">
                                            {{ $reservation->bookItem->book->title ?? 'Tidak Diketahui' }}
                                        </td>

                                        <!-- Kolom Status -->
                                        <td class="px-6 py-4">
                                            @php
                                                $statusConfig = [
                                                    'PENDING' => ['color' => 'bg-yellow-100 text-yellow-800'],
                                                    'CONFIRMED' => ['color' => 'bg-blue-100 text-blue-800'],
                                                    'FULFILLED' => ['color' => 'bg-green-100 text-green-800'],
                                                    'CANCELLED' => ['color' => 'bg-red-100 text-red-800'],
                                                    'EXPIRED' => ['color' => 'bg-gray-100 text-gray-700'],
                                                ];
                                                $config = $statusConfig[$reservation->status] ?? ['color' => 'bg-gray-100 text-gray-700', 'dot' => '●'];
                                            @endphp
                                            <span
                                                class="inline-block px-3 py-1 text-xs font-semibold rounded-full {{ $config['color'] }}">
                                                {{ $config['dot'] }} {{ ucfirst(strtolower($reservation->status)) }}
                                            </span>
                                        </td>

                                        <!-- Kolom Tanggal -->
                                        <td class="px-6 py-4 text-gray-700 text-sm">
                                            {{ optional($reservation->reserved_at)->format('d M Y H:i') ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-700 text-sm">
                                            {{ optional($reservation->expires_at)->format('d M Y H:i') ?? '-' }}
                                        </td>

                                        <!-- Kolom Aksi -->
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center items-center gap-2">
                                                <a href="{{ route('reservations.show', $reservation) }}"
                                                    class="inline-flex items-center justify-center bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-2 rounded transition duration-100">
                                                    Lihat
                                                </a>
                                                @can('reservation.update.reservations')
                                                    <a href="{{ route('reservations.edit', $reservation) }}"
                                                        class="inline-flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-semibold px-3 py-2 rounded transition duration-100">
                                                        Edit
                                                    </a>
                                                @endcan
                                                @can('reservation.delete.reservations')
                                                    <form action="{{ route('reservations.destroy', $reservation) }}" method="POST"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus reservasi ini?')"
                                                        class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-2 rounded transition duration-100">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                        {{ $reservations->links() }}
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
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Belum Ada Reservasi</h3>
                    <p class="text-gray-600 mb-6">Buat reservasi pertama untuk anggota atau buku tertentu.</p>
                    @can('reservation.create.reservations')
                        <a href="{{ route('reservations.create') }}"
                            class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded shadow-sm transition duration-100">
                            + Buat Reservasi
                        </a>
                    @endcan
                </div>
            @endif
        </div>
    </div>
</x-app-layout>