<x-app-layout>
    <div class="py-10">
        <div class="max-w-lg mx-auto bg-white shadow-md rounded-lg p-8 text-center">

            {{-- Ikon Status --}}
            @if (session('payment_status') === 'success')
                <div class="mb-4">
                    <div
                        class="w-16 h-16 mx-auto bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-green-700 mt-3">Pembayaran Berhasil!</h2>
                    <p class="text-gray-600 mt-1">Terima kasih, pembayaran denda Anda telah diterima.</p>
                </div>
            @elseif (session('payment_status') === 'pending')
                <div class="mb-4">
                    <div
                        class="w-16 h-16 mx-auto bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-yellow-700 mt-3">Menunggu Konfirmasi</h2>
                    <p class="text-gray-600 mt-1">Pembayaran Anda sedang diproses oleh sistem.</p>
                </div>
            @else
                <div class="mb-4">
                    <div class="w-16 h-16 mx-auto bg-red-100 text-red-600 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-semibold text-red-700 mt-3">Pembayaran Gagal</h2>
                    <p class="text-gray-600 mt-1">Terjadi kesalahan saat memproses transaksi Anda.</p>
                </div>
            @endif

            {{-- Informasi Denda --}}
            @if(isset($fine))
                <div class="mt-6 text-left border-t pt-4">
                    <h3 class="font-semibold text-gray-800 mb-2">Detail Pembayaran</h3>
                    <p><strong>Nominal:</strong> Rp {{ number_format($fine->amount, 0, ',', '.') }}</p>
                    <p><strong>Deskripsi:</strong> {{ $fine->description }}</p>
                    <p><strong>Status:</strong>
                        <span class="font-semibold {{ $fine->paid ? 'text-green-600' : 'text-red-600' }}">
                            {{ $fine->paid ? 'Lunas' : 'Belum Dibayar' }}
                        </span>
                    </p>
                </div>
            @endif

            {{-- Tombol kembali --}}
            <div class="mt-8">
                <a href="{{ route('loans.index') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded shadow-sm">
                    ← Kembali ke Daftar Loans
                </a>
            </div>
        </div>
    </div>
</x-app-layout>