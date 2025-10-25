<x-app-layout>
    {{-- Slot Header tidak diisi karena judul akan diletakkan di dalam card --}}
    
    <div class="py-8">
        {{-- Menggunakan lebar yang lebih luas (95%) seperti di index role --}}
        <div class="max-w-[95%] mx-auto sm:px-6 lg:px-8">

            {{-- Card Kontainer: Mengambil styling dari index role --}}
            <div class="bg-white shadow-md sm:rounded-lg p-6">

                {{-- Header Judul + Tombol --}}
                <div class="flex justify-between items-center mb-6">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __("Daftar Buku") }}
                    </h2>

                    {{-- Tombol Tambah Buku dengan Permission Check (diasumsikan 'manage_books') --}}
                    @if (auth()->user()->hasPermission('manage_books'))
                        <a href="{{ route('books.create') }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow-sm flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Tambah Buku
                        </a>
                    @endif
                </div>

                {{-- Alert Messages (dipertahankan seperti di file role index) --}}
                @if (session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                
                {{-- Table Section (Menggunakan styling index role) --}}
                @if ($books->count() > 0)
                    <div class="overflow-x-auto">
                        {{-- Tambah style line-height agar jarak baris sedikit lebih rapat --}}
                        <table class="min-w-full divide-y divide-gray-200 text-sm" style="line-height: 1.3;">
                            <thead class="bg-gray-100">
                                <tr class="text-gray-700 uppercase text-xs tracking-wider">
                                    <th class="px-4 py-2 text-left font-semibold">Judul</th>
                                    <th class="px-4 py-2 text-left font-semibold">Penulis</th>
                                    <th class="px-4 py-2 text-left font-semibold">Kategori</th>
                                    <th class="px-4 py-2 text-left font-semibold">Stok Tersedia</th>
                                    <th class="px-4 py-2 text-left font-semibold">Status</th>
                                    <th class="px-4 py-2 text-center font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($books as $book)
                                    <tr class="hover:bg-gray-50 transition duration-100">
                                        <td class="px-4 py-2 font-medium text-gray-900">
                                            {{ $book->title }}
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">
                                            {{-- Menampilkan nama penulis pertama (asumsi relasi Many-to-Many) --}}
                                            {{ $book->authors->first()->name ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">
                                            {{ $book->category->name ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">
                                            {{-- Asumsi $book->available_stock berisi jumlah stok --}}
                                            @php
                                                // Memastikan nilai stok diambil dengan benar dari accessor
                                                $stock = (int) ($book->available_stock ?? 0);
                                                $bgClass = $stock > 5 ? 'bg-green-100 text-green-800' : ($stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                                            @endphp
                                            <span class="inline-block {{ $bgClass }} text-xs font-semibold px-3 py-1 rounded-full">
                                                {{ $stock }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2">
                                            {{-- Asumsi $book->is_active adalah boolean untuk status --}}
                                            @if($book->is_active ?? true)
                                                <span class="inline-block bg-blue-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="inline-block bg-gray-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                                    Non-Aktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <div class="flex justify-center items-center space-x-2">
                                                {{-- Tombol Aksi - Mirip gaya Role Management --}}
                                                <a href="{{ route('books.show', $book) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-xs">
                                                    View
                                                </a>
                                                <a href="{{ route('books.edit', $book) }}" class="text-yellow-600 hover:text-yellow-800 font-semibold text-xs">
                                                    Edit
                                                </a>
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

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $books->links() }}
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <p>Belum ada buku yang terdaftar.</p>
                        @if (auth()->user()->hasPermission('manage_books'))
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
