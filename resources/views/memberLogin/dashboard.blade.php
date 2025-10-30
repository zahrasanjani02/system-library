<x-member-layout>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Selamat Datang, {{ auth()->user()->name }}!</h1>
                <p class="text-gray-600 mt-2">Jelajahi koleksi buku perpustakaan kami</p>
            </div>

            <!-- Search & Filter -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <form action="{{ route('member.dashboard') }}" method="GET" class="space-y-4 sm:space-y-0 sm:flex gap-4">
                    <!-- Search -->
                    <div class="flex-1">
                        <input type="text" name="search" placeholder="Cari buku atau penulis..."
                            value="{{ request('search') }}"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Category Filter -->
                    <div class="sm:w-48">
                        <select name="category" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Search Button -->
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                        🔍 Cari
                    </button>
                </form>
            </div>

            <!-- Books Grid -->
            @if ($books->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($books as $book)
                        <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition overflow-hidden">
                            <!-- Book Cover Placeholder -->
                            <div class="h-48 bg-gradient-to-br from-blue-200 to-blue-400 flex items-center justify-center text-center p-4">
                                @if ($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                        alt="{{ $book->title }}" class="h-full object-cover">
                                @else
                                    <div class="text-center">
                                        <div class="text-4xl mb-2">📚</div>
                                        <p class="text-white text-sm font-semibold">Sampul Tidak Tersedia</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Book Info -->
                            <div class="p-4">
                                <h3 class="font-bold text-gray-900 mb-1 line-clamp-2">{{ $book->title }}</h3>
                                <p class="text-sm text-gray-600 mb-2">{{ $book->author }}</p>
                                
                                <!-- Category -->
                                @if ($book->category)
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded mb-3">
                                        {{ $book->category->name }}
                                    </span>
                                @endif

                                <!-- Availability -->
                                <div class="mb-4">
                                    @if ($book->available_copies > 0)
                                        <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">
                                            ✓ Tersedia ({{ $book->available_copies }})
                                        </span>
                                    @else
                                        <span class="inline-block bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded">
                                            ✕ Tidak Tersedia
                                        </span>
                                    @endif
                                </div>

                                <!-- Button -->
                                <a href="{{ route('member.book-detail', $book) }}"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded text-center transition block">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $books->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <div class="text-gray-500 mb-4">
                        <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-11.747S17.5 6.253 12 6.253z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Buku Tidak Ditemukan</h3>
                    <p class="text-gray-600">Coba ubah filter atau cari dengan kata kunci yang berbeda</p>
                </div>
            @endif
        </div>
    </div>
</x-member-layout>