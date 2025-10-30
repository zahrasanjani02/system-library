<x-app-layout>
    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-md sm:rounded-lg p-6 mb-6 flex justify-between items-center">
                <div>
                    <h2 class="font-semibold text-2xl text-gray-800">Detail Anggota</h2>
                    <p class="text-gray-600 text-sm mt-1">Informasi lengkap anggota perpustakaan</p>
                </div>
                <a href="{{ route('members.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-2 px-4 rounded shadow-sm">
                    ← Kembali
                </a>
            </div>

            <div class="bg-white shadow-lg rounded-lg p-6 border border-gray-100">
                <h3 class="font-semibold text-lg text-gray-800 mb-3">👤 Informasi Pribadi</h3>
                <p><strong>Nama:</strong> {{ $member->name }}</p>
                <p><strong>Email:</strong> {{ $member->email }}</p>
                <p><strong>Telepon:</strong> {{ $member->phone ?? '-' }}</p>
                <p><strong>Alamat:</strong> {{ $member->address ?? '-' }}</p>

                <hr class="my-4">

                <h3 class="font-semibold text-lg text-gray-800 mb-3">📘 Tipe Keanggotaan</h3>
                <p>{{ $member->membershipType->name ?? '-' }}</p>

                <hr class="my-4">

                <h3 class="font-semibold text-lg text-gray-800 mb-3">📚 Riwayat Peminjaman</h3>
                @if ($member->loans->count() > 0)
                    <table class="w-full border-collapse border border-gray-200 mb-3">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border px-4 py-2 text-left">Judul Buku</th>
                                <th class="border px-4 py-2 text-center">Tanggal Pinjam</th>
                                <th class="border px-4 py-2 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($member->loans as $loan)
                                <tr>
                                    <td class="border px-4 py-2">{{ $loan->bookItem->book->title ?? '-' }}</td>
                                    <td class="border px-4 py-2 text-center">{{ $loan->borrowed_at->format('d M Y') }}</td>
                                    <td class="border px-4 py-2 text-center">{{ ucfirst($loan->status) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-600">Belum ada riwayat peminjaman.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>