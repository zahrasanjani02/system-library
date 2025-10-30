<x-app-layout>
    <div class="py-8">
        <div class="max-w-[95%] mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __("Daftar Tipe Keanggotaan") }}
                    </h2>
                    <a href="{{ route('membership-types.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow-sm">
                        + Tambah Tipe
                    </a>
                </div>

                @if (session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($types->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-100">
                                <tr class="text-gray-700 uppercase text-xs tracking-wider">
                                    <th class="px-4 py-2 text-left font-semibold">Nama</th>
                                    <th class="px-4 py-2 text-left font-semibold">Deskripsi</th>
                                    <th class="px-4 py-2 text-left font-semibold">Batas Pinjam</th>
                                    <th class="px-4 py-2 text-left font-semibold">Harga</th>
                                    <th class="px-4 py-2 text-center font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($types as $type)
                                    <tr class="hover:bg-gray-50 transition duration-100">
                                        <td class="px-4 py-2 font-medium text-gray-900">{{ $type->name }}</td>
                                        <td class="px-4 py-2 text-gray-700">{{ $type->description ?? '-' }}</td>
                                        <td class="px-4 py-2 text-gray-700">{{ $type->borrow_limit }}</td>
                                        <td class="px-4 py-2 text-gray-700">{{ $type->price ? 'Rp' . number_format($type->price, 0, ',', '.') : '-' }}</td>
                                        <td class="px-4 py-2 text-center">
                                            <div class="flex justify-center space-x-2">
                                                <a href="{{ route('membership-types.edit', $type) }}"
                                                   class="bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-semibold px-3 py-1 rounded">Edit</a>
                                                <form action="{{ route('membership-types.destroy', $type) }}" method="POST"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus tipe ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $types->links() }}
                    </div>
                @else
                    <p class="text-center text-gray-500 mt-4">Belum ada tipe keanggotaan yang terdaftar.</p>
                @endif

                {{-- Tombol kembali ke daftar anggota --}}
                <div class="mt-6">
                    <a href="{{ route('members.index') }}"
                       class="text-blue-600 hover:text-blue-800 text-sm font-semibold">
                        ← Kembali ke Daftar Anggota
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
