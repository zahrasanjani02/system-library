<x-app-layout>
    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white shadow-md sm:rounded-lg p-6 mb-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h2 class="font-semibold text-2xl text-gray-800">Kebijakan Denda</h2>
                        <p class="text-gray-600 text-sm mt-1">Kelola aturan dan kebijakan denda peminjaman buku</p>
                    </div>
                    <a href="{{ route('fine_policies.create') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow-sm transition">
                        + Tambah Kebijakan
                    </a>
                </div>
            </div>

            <!-- Success Alert -->
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-md">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">✓</span>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Table -->
            @if ($finePolicies->count() > 0)
                <div class="bg-white shadow-lg rounded-lg overflow-hidden border border-gray-100">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr class="text-gray-700 text-sm font-semibold">
                                    <th class="px-6 py-4 text-left">Nama Kebijakan</th>
                                    <th class="px-6 py-4 text-left">Denda/Hari</th>
                                    <th class="px-6 py-4 text-left">Denda Maksimal</th>
                                    <th class="px-6 py-4 text-left">Toleransi (Hari)</th>
                                    <th class="px-6 py-4 text-left">Status</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($finePolicies as $policy)
                                    <tr class="hover:bg-gray-50 transition duration-100">
                                        <td class="px-6 py-4 font-medium text-gray-900">{{ $policy->name }}</td>
                                        <td class="px-6 py-4 text-gray-700">
                                            Rp {{ number_format($policy->fine_per_day, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-700">
                                            Rp {{ number_format($policy->max_fine ?? 0, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-700">
                                            {{ $policy->grace_period_days }} hari
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                                                        @if($policy->status === 'ACTIVE') 
                                                            bg-green-100 text-green-800
                                                        @else 
                                                            bg-gray-100 text-gray-800
                                                        @endif">
                                                ● {{ $policy->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center items-center gap-2">
                                                <a href="{{ route('fine_policies.edit', $policy) }}"
                                                    class="inline-flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-semibold px-3 py-2 rounded transition">
                                                    ✏️ Edit
                                                </a>
                                                <form action="{{ route('fine_policies.destroy', $policy) }}" method="POST"
                                                    class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Hapus kebijakan ini?')"
                                                        class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-2 rounded transition">
                                                        🗑️ Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white shadow-md rounded-lg p-12 text-center border border-gray-100">
                    <div class="text-gray-500 mb-4">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Belum Ada Kebijakan</h3>
                    <p class="text-gray-600 mb-6">Buat kebijakan denda pertama untuk mengatur aturan peminjaman buku.</p>
                    <a href="{{ route('fine_policies.create') }}"
                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded shadow-sm transition">
                        + Buat Kebijakan
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>