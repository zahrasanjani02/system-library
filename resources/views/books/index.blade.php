<x-app-layout>
    <div class="py-8">
        <div class="max-w-[95%] mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __("Daftar Buku") }}
                    </h2>

                    @if (auth()->user()->hasPermission('book.create.books'))
                        <a href="{{ route('books.create') }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow-sm flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Tambah Buku
                        </a>
                    @endif
                </div>

                @if (session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                {{ session('error') }}
            </div>
            @endif


                @if ($books->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm" style="line-height: 1.3;">
                            <thead class="bg-gray-100">
                                <tr class="text-gray-700 uppercase text-xs tracking-wider">
                                    <th class="px-4 py-2 text-left font-semibold">Judul</th>
                                    <th class="px-4 py-2 text-left font-semibold">Penulis</th>
                                    <th class="px-4 py-2 text-left font-semibold">Kategori</th>
                                    <th class="px-4 py-2 text-center font-semibold">Total Stok</th>
                                    <th class="px-4 py-2 text-center font-semibold">Stok Tersedia</th>
                                    <th class="px-4 py-2 text-center font-semibold">Bahasa</th>
                                    <th class="px-4 py-2 text-center font-semibold">Edisi</th>
                                    <th class="px-4 py-2 text-center font-semibold">Harga</th>
                                    <th class="px-4 py-2 text-center font-semibold">Status</th>
                                    <th class="px-4 py-2 text-center font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($books as $book)
                                    <tr class="hover:bg-gray-50 transition duration-100">
                                        <td class="px-4 py-2 font-medium text-gray-900">{{ $book->title }}</td>
                                        <td class="px-4 py-2 text-gray-700">
                                            {{ $book->authors->pluck('name')->join(', ') ?: 'N/A' }}
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">
                                            {{ $book->category->name ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-2 text-center">{{ $book->total_copies }}</td>
                                        <td class="px-4 py-2 text-center">
                                            <span class="inline-block bg-yellow-100 text-yellow-800 text-xs font-semibold px-3 py-1 rounded-full">
                                                {{ $book->available_copies }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 text-center">{{ $book->language ?? '-' }}</td>
                                        <td class="px-4 py-2 text-center">{{ $book->edition ?? '-' }}</td>
                                        <td class="px-4 py-2 text-center">
                                            {{ $book->price ? 'Rp ' . number_format($book->price, 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            @if($book->status === 'ACTIVE')
                                                <span class="bg-blue-500 text-white text-xs font-semibold px-3 py-1 rounded-full">Aktif</span>
                                            @elseif($book->status === 'INACTIVE')
                                                <span class="bg-gray-500 text-white text-xs font-semibold px-3 py-1 rounded-full">Non-Aktif</span>
                                            @else
                                                <span class="bg-red-500 text-white text-xs font-semibold px-3 py-1 rounded-full">Dihapus</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <div class="flex justify-center items-center space-x-2">
                                                <a href="{{ route('books.show', $book) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-xs">View</a>
                                                <a href="{{ route('books.edit', $book) }}" class="text-yellow-600 hover:text-yellow-800 font-semibold text-xs">Edit</a>
                                                <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-xs">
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
                        {{ $books->links() }}
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <p>Belum ada buku yang terdaftar.</p>
                        @if (auth()->user()->hasPermission('book.create.books'))
                            <a href="{{ route('books.create') }}" class="text-blue-500 hover:text-blue-700 font-medium">
                                Tambahkan buku pertama Anda
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
