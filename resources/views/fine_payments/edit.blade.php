<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white shadow-md sm:rounded-lg p-6 mb-6">
                <h2 class="font-semibold text-2xl text-gray-800">Edit Denda Peminjaman</h2>
                <p class="text-gray-600 text-sm mt-1">Ubah detail denda untuk anggota</p>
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
                <form action="{{ route('finePayments.update', $finePayment) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Row 1: Member & Book Loan Info -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Member Selection -->
                        <div>
                            <label for="member_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                Pilih Anggota <span class="text-red-500">*</span>
                            </label>
                            <select name="member_id" id="member_id" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                @foreach ($members as $member)
                                    <option value="{{ $member->id }}" {{ $finePayment->member_id == $member->id ? 'selected' : '' }}>
                                        {{ $member->name }} ({{ $member->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('member_id')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Book Loan Selection -->
                        <div>
                            <label for="book_loan_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                Peminjaman Buku <span class="text-red-500">*</span>
                            </label>
                            <select name="book_loan_id" id="book_loan_id" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                @foreach ($bookLoans as $loan)
                                    <option value="{{ $loan->id }}" {{ $finePayment->book_loan_id == $loan->id ? 'selected' : '' }}>
                                        {{ $loan->bookItem->book->title ?? '-' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('book_loan_id')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 2: Fine Amount -->
                    <div>
                        <label for="fine_amount" class="block text-sm font-semibold text-gray-700 mb-2">
                            Jumlah Denda (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="fine_amount" id="fine_amount" value="{{ $finePayment->fine_amount }}" 
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                            required step="1000">
                        @error('fine_amount')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Row 3: Payment Method -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Metode Pembayaran <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach (['CASH' => 'Tunai', 'BANK_TRANSFER' => 'Transfer Bank', 'CREDIT_CARD' => 'Kartu Kredit', 'E_WALLET' => 'E-Wallet', 'QRIS' => 'QRIS'] as $value => $label)
                                <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                    <input type="radio" name="payment_method" value="{{ $value }}" 
                                        {{ $finePayment->payment_method == $value ? 'checked' : '' }} 
                                        class="w-4 h-4 text-blue-600" required>
                                    <span class="ml-2 text-sm font-medium text-gray-700">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('payment_method')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Row 4: Notes -->
                    <div>
                        <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">
                            Catatan
                        </label>
                        <textarea name="notes" id="notes" rows="3" 
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ $finePayment->notes }}</textarea>
                    </div>

                    <!-- Status Info (Read-only) -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-600 font-medium">Status Pembayaran</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $finePayment->status }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-medium">Dibuat Pada</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $finePayment->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('finePayments.show', $finePayment) }}"
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition duration-100">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition duration-100">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>