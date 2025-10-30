<x-app-layout>
    <div class="py-8">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">
                <h2 class="text-2xl font-semibold mb-4 text-gray-800">Tambah Tipe Keanggotaan</h2>

                <form action="{{ route('membership-types.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block font-semibold text-gray-700">Nama Tipe</label>
                        <input type="text" name="name" id="name"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                            value="{{ old('name') }}" required>
                    </div>

                    <div>
                        <label for="description" class="block font-semibold text-gray-700">Deskripsi</label>
                        <textarea name="description" id="description" rows="3"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="borrow_limit" class="block font-semibold text-gray-700">Batas Pinjaman Buku</label>
                        <input type="number" name="borrow_limit" id="borrow_limit" min="0"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                            value="{{ old('borrow_limit') }}" required>
                    </div>

                    <div>
                        <label for="borrow_duration" class="block font-semibold text-gray-700">Batas Hari Meminjam</label>
                        <input type="number" name="borrow_duration" id="borrow_duration" min="0"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                            value="{{ old('borrow_duration') }}" required>
                        <p class="text-xs text-gray-500 mt-1">Isi dengan jumlah hari maksimal peminjaman (misal: 7).</p>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <a href="{{ route('membership-types.index') }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md font-semibold">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-semibold">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
