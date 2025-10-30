<x-app-layout>
    <div class="py-8">
        <div class="max-w-[70%] mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">
                <h2 class="font-semibold text-xl text-gray-800 mb-6">
                    Edit Reservasi
                </h2>

                <form action="{{ route('reservations.update', $reservation) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Catatan --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                        <textarea name="notes" rows="3"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">{{ old('notes', $reservation->notes) }}</textarea>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('reservations.show', $reservation) }}"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded">
                            Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>