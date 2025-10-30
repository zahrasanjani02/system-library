<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header dengan judul -->
            <div class="bg-white shadow-md sm:rounded-lg p-6 mb-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h2 class="font-semibold text-2xl text-gray-800">Daftar Anggota Perpustakaan</h2>
                        <p class="text-gray-600 text-sm mt-1">Kelola dan pantau semua anggota perpustakaan</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                        <a href="{{ route('membership-types.index') }}"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-2 px-4 rounded shadow-sm text-center">
                            ⚙️ Kelola Tipe Keanggotaan
                        </a>
                        <a href="{{ route('members.create') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow-sm text-center">
                            + Tambah Anggota
                        </a>
                    </div>
                </div>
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

            <!-- Tabel Members -->
            @if ($members->count() > 0)
                <div class="bg-white shadow-lg rounded-lg overflow-hidden border border-gray-100">
                    <!-- Header Tabel -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr class="text-gray-700 text-sm font-semibold">
                                    <th class="px-6 py-4 text-left">Anggota</th>
                                    <th class="px-6 py-4 text-left">Email</th>
                                    <th class="px-6 py-4 text-left">Telepon</th>
                                    <th class="px-6 py-4 text-left">Tipe Anggota</th>
                                    <th class="px-6 py-4 text-left">Status</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($members as $member)
                                    <tr class="hover:bg-gray-50 transition duration-100">
                                        <!-- Kolom Anggota dengan Avatar -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="flex-shrink-0">
                                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-semibold text-sm">
                                                        {{ strtoupper(substr($member->name, 0, 1)) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <p class="font-medium text-gray-900">{{ $member->name }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-gray-700">{{ $member->email }}</td>
                                        <td class="px-6 py-4 text-gray-700">{{ $member->phone }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-block bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1 rounded-full">
                                                {{ $member->membershipType->name ?? 'Tidak Diketahui' }}
                                            </span>
                                        </td>
                                        <!-- Kolom Status -->
                                        <td class="px-6 py-4">
                                            @if ($member->status === 'Active')
                                                <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">
                                                    Aktif
                                                </span>
                                            @elseif ($member->status === 'Suspended')
                                                <span class="inline-block bg-yellow-100 text-yellow-800 text-xs font-semibold px-3 py-1 rounded-full">
                                                    Ditangguhkan
                                                </span>
                                            @else
                                                <span class="inline-block bg-gray-100 text-gray-800 text-xs font-semibold px-3 py-1 rounded-full">
                                                   Non-Aktif
                                                </span>
                                            @endif
                                        </td>
                                        <!-- Kolom Aksi -->
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center items-center gap-2">
                                                <a href="{{ route('members.show', $member) }}"
                                                    class="inline-flex items-center justify-center bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-2 rounded transition duration-100">
                                                    Lihat
                                                </a>
                                                <a href="{{ route('members.edit', $member) }}"
                                                    class="inline-flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-semibold px-3 py-2 rounded transition duration-100">
                                                    Edit
                                                </a>
                                                <form action="{{ route('members.destroy', $member) }}" method="POST"
                                                    class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus anggota ini?')"
                                                        class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-2 rounded transition duration-100">
                                                        Hapus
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
                        {{ $members->links() }}
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white shadow-md rounded-lg p-12 text-center border border-gray-100">
                    <div class="text-gray-500 mb-4">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM12 14a8 8 0 00-8 8v2h16v-2a8 8 0 00-8-8z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Belum Ada Anggota</h3>
                    <p class="text-gray-600 mb-6">Mulai dengan menambahkan anggota pertama ke perpustakaan Anda.</p>
                    <a href="{{ route('members.create') }}"
                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded shadow-sm transition duration-100">
                        + Tambah Anggota Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>