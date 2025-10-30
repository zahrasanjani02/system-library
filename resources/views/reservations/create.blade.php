<x-app-layout>
    <div class="py-8">
        <div class="max-w-[70%] mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">
                <h2 class="font-semibold text-xl text-gray-800 mb-6">
                    Buat Reservasi Baru
                </h2>

                <form action="{{ route('reservations.store') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Anggota --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Anggota</label>
                        <select name="member_id"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200" required>
                            <option value="">-- Pilih Anggota --</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('member_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Item Buku --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Buku</label>
                        <select name="book_item_id"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach ($bookItems as $item)
                                <option value="{{ $item->id }}" {{ old('book_item_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->book->title }} (Kode: {{ $item->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('book_item_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Catatan --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                        <textarea name="notes" rows="3"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">{{ old('notes') }}</textarea>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('reservations.index') }}"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                            Simpan Reservasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>