<x-app-layout>
    <div class="py-8">
        <div class="max-w-[70%] mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">
                <h2 class="font-semibold text-xl text-gray-800 mb-6">
                    Tambah Anggota Baru
                </h2>

                <form action="{{ route('members.store') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Nama --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200" required>
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200" required>
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200" required>
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                        <textarea name="address" rows="3"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">{{ old('address') }}</textarea>
                    </div>

                    {{-- Tipe Keanggotaan (ambil dari DB) --}}
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-sm font-medium text-gray-700">Tipe Keanggotaan</label>
                            <a href="{{ route('membership-types.index') }}"
                               class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                                + Kelola Tipe Keanggotaan
                            </a>
                        </div>
                        <select name="membership_type_id"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200" required>
                            <option value="">-- Pilih Tipe Keanggotaan --</option>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('membership_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Catatan --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                        <textarea name="notes" rows="2"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">{{ old('notes') }}</textarea>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('members.index') }}"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                            Simpan Anggota
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
