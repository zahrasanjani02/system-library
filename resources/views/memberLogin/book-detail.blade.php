<x-app-layout>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Back Button -->
            <a href="{{ route('member.dashboard') }}" class="text-blue-600 hover:text-blue-700 mb-6 inline-block">
                ← Kembali ke Daftar Buku
            </a>

            <!-- Book Detail Card -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
                    <!-- Left: Cover Image -->
                    <div class="md:col-span-1">
                        <div class="h-64 md:h-96 bg-gradient-to-br from-blue-200 to-blue-400 rounded-lg flex items-center justify-center">
                            @if ($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                    alt="{{ $book->title }}" class="h-full w-full object-cover rounded-lg">
                            @else
                                <div class="text-center">
                                    <div class="text-6xl">📚</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Right: Book Info -->
                    <div class="md:col-span-2">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $book->title }}</h1>
                        <p class="text-xl text-gray-600 mb-4">Oleh: <span class="font-semibold">{{ $book->author }}</span></p>

                        <!-- Meta Info -->
                        <div class="space-y-3 mb-6 pb-6 border-b border-gray-200">
                            @if ($book->category)
                                <p><strong>Kategori:</strong> {{ $book->category->name }}</p>
                            @endif
                            @if ($book->publisher)
                                <p><strong>Penerbit:</strong> {{ $book->publisher }}</p>
                            @endif
                            @if ($book->publication_year)
                                <p><strong>Tahun Terbit:</strong> {{ $book->publication_year }}</p>
                            @endif
                            @if ($book->isbn)
                                <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
                            @endif
                            @if ($book->pages)
                                <p><strong>Halaman:</strong> {{ $book->pages }}</p>
                            @endif
                            @if ($book->language)
                                <p><strong>Bahasa:</strong> {{ $book->language }}</p>
                            @endif
                        </div>

                        <!-- Availability -->
                        <div class="mb-6">
                            @if ($book->available_copies > 0)
                                <span class="inline-block bg-green-100 text-green-800 font-semibold px-4 py-2 rounded-lg">
                                    ✓ Tersedia ({{ $book->available_copies }} dari {{ $book->total_copies }})
                                </span>
                            @else
                                <span class="inline-block bg-red-100 text-red-800 font-semibold px-4 py-2 rounded-lg">
                                    ✕ Tidak Tersedia
                                </span>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="space-y-3">
                            @if ($book->available_copies > 0)
                                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition">
                                    📖 Pinjam Buku
                                </button>
                            @else
                                <button class="w-full bg-gray-400 text-white font-bold py-3 px-4 rounded-lg cursor-not-allowed" disabled>
                                    📖 Tidak Bisa Dipinjam (Habis)
                                </button>
                            @endif

                            <button class="w-full bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-4 rounded-lg transition">
                                🔔 Notifikasi Ketersediaan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                @if ($book->description)
                    <div class="px-6 py-6 border-t border-gray-200 bg-gray-50">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Deskripsi</h3>
                        <p class="text-gray-700 leading-relaxed">{{ $book->description }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>