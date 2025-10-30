<x-app-layout>
    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <a href="{{ route('members.index') }}"
                       class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-2 px-4 rounded shadow-sm">
                        ← Kembali ke Membership
                    </a>

                    <a href="{{ route('membership-types.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow-sm">
                        + Tambah Tipe Baru
                    </a>
                </div>

                <h2 class="text-2xl font-semibold mb-4 text-gray-800">Kelola Tipe Keanggotaan</h2>

                <table class="min-w-full text-sm text-gray-700 border-collapse">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left font-semibold">Nama Tipe</th>
                            <th class="px-4 py-2 text-left font-semibold">Deskripsi</th>
                            <th class="px-4 py-2 text-left font-semibold">Batas Pinjaman Buku</th>
                            <th class="px-4 py-2 text-left font-semibold">Batas Hari Meminjam</th>
                            <th class="px-4 py-2 text-left font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($membershipTypes as $type)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $type->name }}</td>
                                <td class="px-4 py-2">{{ $type->description }}</td>
                                <td class="px-4 py-2">{{ $type->borrow_limit }}</td>
                                <td class="px-4 py-2">
                                    {{ $type->borrow_duration > 0 ? $type->borrow_duration . ' hari' : '-' }}
                                </td>
                                <td class="px-4 py-2 flex items-center space-x-3">
    <a href="{{ route('membership-types.edit', $type) }}"
       class="text-yellow-600 hover:text-yellow-800 font-semibold">
        Edit
    </a>
    <form action="{{ route('membership-types.destroy', $type) }}" method="POST" class="inline">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="text-red-600 hover:text-red-800 font-semibold focus:outline-none">
            Hapus
        </button>
    </form>
</td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
