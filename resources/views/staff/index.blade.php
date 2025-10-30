<x-app-layout>
    <div class="py-8">
        <div class="max-w-[95%] mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">

                {{-- Header --}}
                <div class="flex justify-between items-center mb-6">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Staff Management
                    </h2>

                    <a href="{{ route('staff.create') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow-sm">
                        + Add New Staff
                    </a>
                </div>

                {{-- Alert Messages --}}
                @if (session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Table --}}
                @if ($staff->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm" style="line-height: 1.3;">
                            <thead class="bg-gray-100">
                                <tr class="text-gray-700 uppercase text-xs tracking-wider">
                                    <th class="px-4 py-2 text-left font-semibold">#</th>
                                    <th class="px-4 py-2 text-left font-semibold">Name</th>
                                    <th class="px-4 py-2 text-left font-semibold">Email</th>
                                    <th class="px-4 py-2 text-left font-semibold">Role</th>
                                    <th class="px-4 py-2 text-center font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($staff as $user)
                                    <tr class="hover:bg-gray-50 transition duration-100">
                                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-2 font-medium text-gray-900">{{ $user->name }}</td>
                                        <td class="px-4 py-2 text-gray-700">{{ $user->email }}</td>
                                        <td class="px-4 py-2">
                                            @if ($user->role)
                                                <span
                                                    class="inline-block bg-gray-200 text-gray-800 text-xs font-semibold px-3 py-1 rounded-full">
                                                    {{ $user->role->name }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">No Role</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <div class="flex justify-center gap-3">
                                                <a href="{{ route('staff.edit', $user->id) }}"
                                                    class="text-yellow-600 hover:text-yellow-800 font-semibold">Edit</a>
                                                <form action="{{ route('staff.destroy', $user->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this staff?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-800 font-semibold">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <p>No staff accounts found.</p>
                        <a href="{{ route('staff.create') }}" class="text-blue-500 hover:text-blue-700 font-medium">
                            Create your first staff →
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>