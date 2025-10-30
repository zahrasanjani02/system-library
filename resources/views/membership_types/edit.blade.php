<x-app-layout>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">
                <h2 class="text-2xl font-semibold mb-4 text-gray-800">
                    Edit Tipe Keanggotaan
                </h2>

                <form action="{{ route('membership-types.update', $membership_type->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-gray-700 font-semibold mb-1" for="name">Nama Tipe</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $membership_type->name) }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-1" for="description">Deskripsi</label>
                        <textarea name="description" id="description" rows="3"
                                  class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $membership_type->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-1" for="borrow_limit">Batas Pinjaman Buku</label>
                        <input type="number" name="borrow_limit" id="borrow_limit"
                               value="{{ old('borrow_limit', $membership_type->borrow_limit) }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-1" for="borrow_duration">Batas Hari Meminjam</label>
                        <input type="number" name="borrow_duration" id="borrow_duration"
                               value="{{ old('borrow_duration', $membership_type->borrow_duration) }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div class="flex justify-between mt-6">
                        <a href="{{ route('membership-types.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm font-semibold">
                            ← Kembali
                        </a>
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
