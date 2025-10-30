<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white shadow-md sm:rounded-lg p-6 mb-6">
                <h2 class="font-semibold text-2xl text-gray-800">Buat Denda Manual</h2>
                <p class="text-gray-600 text-sm mt-1">Buat denda baru untuk anggota yang terlambat mengembalikan buku</p>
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
                <form action="{{ route('finePayments.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Row 1: Member Selection -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="member_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                Pilih Anggota <span class="text-red-500">*</span>
                            </label>
                            <select name="member_id" id="member_id" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                <option value="">-- Pilih Anggota --</option>
                                @foreach ($members as $member)
                                    <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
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
                                Pilih Peminjaman Buku <span class="text-red-500">*</span>
                            </label>
                            <select name="book_loan_id" id="book_loan_id" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                <option value="">-- Pilih Peminjaman --</option>
                            </select>
                            @error('book_loan_id')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 2: Book & Dates Info (Read-only) -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <p class="text-xs text-gray-600 font-medium">Judul Buku</p>
                                <p id="book_title" class="text-sm font-semibold text-gray-800">-</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-medium">Tanggal Jatuh Tempo</p>
                                <p id="due_date" class="text-sm font-semibold text-gray-800">-</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-medium">Hari Terlambat</p>
                                <p id="overdue_days" class="text-sm font-semibold text-red-600">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Fine Calculation -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Daily Fine -->
                        <div>
                            <label for="daily_fine" class="block text-sm font-semibold text-gray-700 mb-2">
                                Denda per Hari (Rp) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="daily_fine" id="daily_fine" value="{{ old('daily_fine', 5000) }}" 
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                placeholder="5000" required step="1000">
                            <p class="text-xs text-gray-500 mt-1">Default: Rp 5.000</p>
                            @error('daily_fine')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Total Fine Amount -->
                        <div>
                            <label for="fine_amount" class="block text-sm font-semibold text-gray-700 mb-2">
                                Total Denda (Rp) <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-center gap-2">
                                <input type="number" name="fine_amount" id="fine_amount" value="{{ old('fine_amount') }}" 
                                    class="flex-1 border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                    placeholder="0" required step="1000">
                                <button type="button" onclick="calculateFine()" 
                                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-4 py-3 rounded-lg transition duration-100">
                                    Hitung
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Otomatis: Hari Terlambat × Denda per Hari</p>
                            @error('fine_amount')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 4: Payment Method -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Metode Pembayaran <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach (['CASH' => 'Tunai', 'BANK_TRANSFER' => 'Transfer Bank', 'CREDIT_CARD' => 'Kartu Kredit', 'E_WALLET' => 'E-Wallet', 'QRIS' => 'QRIS'] as $value => $label)
                                <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                    <input type="radio" name="payment_method" value="{{ $value }}" {{ old('payment_method') == $value ? 'checked' : '' }} class="w-4 h-4 text-blue-600" required>
                                    <span class="ml-2 text-sm font-medium text-gray-700">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('payment_method')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Row 5: Notes -->
                    <div>
                        <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">
                            Catatan/Deskripsi
                        </label>
                        <textarea name="notes" id="notes" rows="3" 
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Tambahkan catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('finePayments.index') }}"
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition duration-100">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition duration-100">
                            Simpan Denda
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Load book loans ketika member dipilih
        document.getElementById('member_id').addEventListener('change', function() {
            const memberId = this.value;
            const loanSelect = document.getElementById('book_loan_id');
            
            if (!memberId) {
                loanSelect.innerHTML = '<option value="">-- Pilih Peminjaman --</option>';
                resetBookInfo();
                return;
            }

            // Fetch loans untuk member terpilih
            fetch(`/api/members/${memberId}/overdue-loans`)
                .then(response => response.json())
                .then(data => {
                    loanSelect.innerHTML = '<option value="">-- Pilih Peminjaman --</option>';
                    if (data.loans && data.loans.length > 0) {
                        data.loans.forEach(loan => {
                            const option = document.createElement('option');
                            option.value = loan.id;
                            option.textContent = `${loan.book_title} (Terlambat: ${loan.overdue_days} hari)`;
                            option.dataset.bookTitle = loan.book_title;
                            option.dataset.dueDate = loan.due_date;
                            option.dataset.overdayDays = loan.overdue_days;
                            loanSelect.appendChild(option);
                        });
                    } else {
                        const option = document.createElement('option');
                        option.disabled = true;
                        option.textContent = 'Tidak ada peminjaman yang terlambat';
                        loanSelect.appendChild(option);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal memuat data peminjaman');
                });
        });

        // Update info ketika loan dipilih
        document.getElementById('book_loan_id').addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            if (option.value) {
                document.getElementById('book_title').textContent = option.dataset.bookTitle || '-';
                document.getElementById('due_date').textContent = option.dataset.dueDate || '-';
                document.getElementById('overdue_days').textContent = (option.dataset.overdayDays || 0) + ' hari';
            } else {
                resetBookInfo();
            }
        });

        // Calculate fine function
        function calculateFine() {
            const overdayDays = parseInt(document.getElementById('overdue_days').textContent) || 0;
            const dailyFine = parseInt(document.getElementById('daily_fine').value) || 0;
            const totalFine = overdayDays * dailyFine;
            
            if (overdayDays > 0 && dailyFine > 0) {
                document.getElementById('fine_amount').value = totalFine;
            } else {
                alert('Pilih peminjaman dan masukkan denda per hari terlebih dahulu');
            }
        }

        // Reset book info
        function resetBookInfo() {
            document.getElementById('book_title').textContent = '-';
            document.getElementById('due_date').textContent = '-';
            document.getElementById('overdue_days').textContent = '-';
            document.getElementById('fine_amount').value = '';
        }
    </script>
</x-app-layout>