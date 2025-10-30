<x-app-layout>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">
                <h2 class="text-2xl font-semibold mb-4 text-gray-800">
                    Detail Reservasi
                </h2>

                <table class="min-w-full text-sm text-gray-700 border-separate border-spacing-y-2">
                    <tr>
                        <td class="font-semibold w-48">Anggota</td>
                        <td>{{ $reservation->member->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold">Buku</td>
                        <td>{{ $reservation->bookItem->book->title ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold">Kode Item</td>
                        <td>{{ $reservation->bookItem->code ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold">Status</td>
                        <td>
                            <span
                                class="px-2 py-1 text-xs font-semibold rounded
                                {{ $reservation->status === 'PENDING' ? 'bg-yellow-100 text-yellow-700' :
    ($reservation->status === 'CONFIRMED' ? 'bg-blue-100 text-blue-700' :
        ($reservation->status === 'FULFILLED' ? 'bg-green-100 text-green-700' :
            ($reservation->status === 'CANCELLED' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700'))) }}">
                                {{ $reservation->status }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="font-semibold">Dipesan Pada</td>
                        <td>{{ $reservation->reserved_at?->format('d M Y H:i') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold">Kedaluwarsa</td>
                        <td>{{ $reservation->expires_at?->format('d M Y H:i') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold">Catatan</td>
                        <td>{{ $reservation->notes ?? '-' }}</td>
                    </tr>
                </table>

                <div class="mt-6 flex justify-between">
                    <a href="{{ route('reservations.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white text-xs font-semibold px-3 py-2 rounded">
                        ← Kembali
                    </a>

                    <div class="flex gap-2">
                        @can('reservation.confirm.reservations')
                            @if ($reservation->status === 'PENDING')
                                <form action="{{ route('reservations.confirm', $reservation) }}" method="POST">
                                    @csrf @method('PUT')
                                    <button
                                        class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2 rounded">
                                        Konfirmasi
                                    </button>
                                </form>
                            @endif
                        @endcan

                        @can('reservation.fulfill.reservations')
                            @if ($reservation->status === 'CONFIRMED')
                                <form action="{{ route('reservations.fulfill', $reservation) }}" method="POST">
                                    @csrf @method('PUT')
                                    <button
                                        class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-3 py-2 rounded">
                                        Tandai Dipenuhi
                                    </button>
                                </form>
                            @endif
                        @endcan

                        @can('reservation.cancel.reservations')
                            @if (in_array($reservation->status, ['PENDING', 'CONFIRMED']))
                                <form action="{{ route('reservations.cancel', $reservation) }}" method="POST">
                                    @csrf @method('PUT')
                                    <button
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-semibold px-3 py-2 rounded">
                                        Batalkan
                                    </button>
                                </form>
                            @endif
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>