<x-app-layout>
    <div class="p-6 max-w-4xl mx-auto">
        <a href="{{ route('books.index') }}" class="text-sm underline mb-4 inline-block">← Kembali ke Daftar Buku</a>
        <h1 class="text-2xl font-bold mb-6">Detail Buku</h1>

        <!-- Detail Buku (Grid 2 Kolom) -->
        <div class="grid grid-cols-2 gap-6 bg-white p-6 rounded-lg shadow mb-6">

            <!-- Cover Buku -->
            <div class="col-span-2 flex items-start gap-6">
                @if ($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Cover Buku"
                        class="w-32 h-40 object-cover rounded shadow">
                @else
                    <div class="w-32 h-40 bg-gray-100 rounded flex items-center justify-center text-gray-400">No Cover</div>
                @endif

                <div>
                    <p class="font-semibold">Judul</p>
                    <p>{{ $book->title }}</p>

                    <p class="font-semibold mt-2">Penulis</p>
                    <p>{{ $book->author ?? $book->authors->pluck('name')->join(', ') ?? '-' }}</p>

                    <p class="font-semibold mt-2">ISBN</p>
                    <p>{{ $book->isbn }}</p>

                    <p class="font-semibold mt-2">Tahun Terbit</p>
                    <p>{{ $book->publication_year }}</p>
                </div>
            </div>

            <!-- Publisher -->
            <div>
                <p class="font-semibold">Publisher</p>
                <p>{{ $book->publisher->name ?? '-' }}</p>
            </div>

            <!-- Category -->
            <div>
                <p class="font-semibold">Kategori</p>
                <p>{{ $book->category->name ?? '-' }}</p>
            </div>

            <!-- Language -->
            <div>
                <p class="font-semibold">Bahasa</p>
                <p>{{ $book->language ?? '-' }}</p>
            </div>

            <!-- Edition -->
            <div>
                <p class="font-semibold">Edisi</p>
                <p>{{ $book->edition ?? '-' }}</p>
            </div>

            <!-- Total Copies -->
            <div>
                <p class="font-semibold">Total Stok</p>
                <p>{{ $book->total_copies ?? 0 }}</p>
            </div>

            <!-- Available Copies -->
            <div>
                <p class="font-semibold">Stok Tersedia</p>
                <p>{{ $book->available_copies ?? 0 }}</p>
            </div>

            <!-- Price -->
            <div>
                <p class="font-semibold">Harga</p>
                <p>
                    @if($book->price)
                        Rp {{ number_format($book->price, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </p>
            </div>

            <!-- Status -->
            <div>
                <p class="font-semibold">Status</p>
                @php
                    $statusClasses = [
                        'ACTIVE' => 'bg-green-100 text-green-700',
                        'INACTIVE' => 'bg-yellow-100 text-yellow-700',
                        'REMOVED' => 'bg-red-100 text-red-700'
                    ];
                    $statusLabel = $book->status ?? 'ACTIVE';
                @endphp
                <span
                    class="px-3 py-1 text-sm rounded-full {{ $statusClasses[$statusLabel] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <!-- Deskripsi -->
            <div class="col-span-2 mt-4">
                <p class="font-semibold mb-1">Deskripsi</p>
                <p class="text-gray-700 whitespace-pre-line">{{ $book->description ?? '-' }}</p>
            </div>
        </div>

        <!-- Daftar Item Buku -->
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Daftar Item Buku</h2>
                <button onclick="openModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow">
                    + Tambah Item
                </button>

            </div>

            @if($book->items->count() > 0)
                <ul class="divide-y">
                    @foreach($book->items as $item)
                        <li class="flex justify-between items-center py-2">
                            <span>{{ $item->code }} ({{ ucfirst($item->status) }})</span>
                            <form action="{{ route('book-items.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada item buku yang terdaftar.</p>
            @endif
        </div>
    </div>

    <!-- Modal Tambah Item -->
    <!-- Modal Tambah Item -->
    <!-- Modal Tambah Item -->
    <div id="addItemModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white p-6 rounded-lg shadow w-[400px]">
            <h3 class="text-lg font-semibold mb-4">Tambah Item Buku</h3>

            <form method="POST" action="{{ route('book-items.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">

                <div>
                    <label class="block mb-1">Kode Item</label>
                    <input name="code" class="w-full border rounded-lg p-2" required>
                </div>

                <div>
                    <label class="block mb-1">Status</label>
                    <select name="status" class="w-full border rounded-lg p-2" required>
                        <option value="available">Available</option>
                        <option value="borrowed">Borrowed</option>
                        <option value="damaged">Damaged</option>
                    </select>
                </div>

                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded-lg">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('addItemModal');

        function openModal() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</x-app-layout>