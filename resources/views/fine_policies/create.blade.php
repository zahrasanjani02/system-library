<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white shadow-md sm:rounded-lg p-6 mb-6">
                <h2 class="font-semibold text-2xl text-gray-800">Tambah Kebijakan Denda</h2>
                <p class="text-gray-600 text-sm mt-1">Buat kebijakan baru untuk mengatur aturan denda</p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-md">
                    <strong class="block mb-2">Terjadi Kesalahan!</strong>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <div class="bg-white shadow-md sm:rounded-lg p-6">
                <form action="{{ route('fine_policies.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Nama Kebijakan -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Kebijakan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Contoh: Denda Standar" required>
                        @error('name')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Denda per Hari -->
                    <div>
                        <label for="fine_per_day" class="block text-sm font-semibold text-gray-700 mb-2">
                            Denda per Hari (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="fine_per_day" id="fine_per_day" value="{{ old('fine_per_day') }}"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="5000" step="1000" required>
                        <p class="text-xs text-gray-500 mt-1">Contoh: 5000 untuk Rp 5.000 per hari</p>
                        @error('fine_per_day')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Denda Maksimal -->
                    <div>
                        <label for="max_fine" class="block text-sm font-semibold text-gray-700 mb-2">
                            Denda Maksimal (Rp)
                        </label>
                        <input type="number" name="max_fine" id="max_fine" value="{{ old('max_fine') }}"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="100000" step="1000">
                        <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ada batasan maksimal</p>
                        @error('max_fine')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Grace Period -->
                    <div>
                        <label for="grace_period_days" class="block text-sm font-semibold text-gray-700 mb-2">
                            Toleransi Keterlambatan (Hari) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="grace_period_days" id="grace_period_days"
                            value="{{ old('grace_period_days', 0) }}"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="0" min="0" required>
                        <p class="text-xs text-gray-500 mt-1">Jumlah hari sebelum denda dimulai (0 = tidak ada
                            toleransi)</p>
                        @error('grace_period_days')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description" id="description" rows="3"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Tambahkan deskripsi kebijakan (opsional)">{{ old('description') }}</textarea>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status" id="status"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required>
                            <option value="ACTIVE" {{ old('status') === 'ACTIVE' ? 'selected' : '' }}>Aktif</option>
                            <option value="INACTIVE" {{ old('status') === 'INACTIVE' ? 'selected' : '' }}>Nonaktif
                            </option>
                        </select>
                        @error('status')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('fine_policies.index') }}"
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition">
                            Simpan Kebijakan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>