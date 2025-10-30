<x-app-layout>
    <div class="py-8">
        <div class="max-w-[95%] mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-md sm:rounded-lg p-6">

                {{-- Header Judul + Tombol --}}
                <div class="flex justify-between items-center mb-6">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __("Daftar Role User") }}
                    </h2>

                    @if (auth()->user()->hasPermission('system.manage.roles'))
                        <a href="{{ route('user-roles.create') }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow-sm">
                            + Add New Role
                        </a>
                    @endif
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

                {{-- Table Section --}}
                @if ($roles->count() > 0)
                    <div class="overflow-x-auto">
                        {{-- Tambah style line-height agar jarak baris sedikit lebih rapat --}}
                        <table class="min-w-full divide-y divide-gray-200 text-sm" style="line-height: 1.3;">
                            <thead class="bg-gray-100">
                                <tr class="text-gray-700 uppercase text-xs tracking-wider">
                                    <th class="px-4 py-2 text-left font-semibold">Name</th>
                                    <th class="px-4 py-2 text-left font-semibold">Display Name</th>
                                    <th class="px-4 py-2 text-left font-semibold">Users</th>
                                    <th class="px-4 py-2 text-left font-semibold">Permissions</th>
                                    <th class="px-4 py-2 text-left font-semibold">Status</th>
                                    <th class="px-4 py-2 text-center font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($roles as $role)
                                    <tr class="hover:bg-gray-50 transition duration-100">
                                        <td class="px-4 py-2 font-bold text-gray-900">
                                            {{ strtoupper($role->name) }}
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">
                                            {{ $role->display_name }}
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">
                                            {{ $role->users->count() }}
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">
                                            {{ $role->permissions->count() }}
                                        </td>
                                        <td class="px-4 py-2">
                                            @if($role->is_active ?? true)
                                                <span class="inline-block bg-green-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-block bg-red-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <div class="flex justify-center items-center">
                                                <a href="{{ route('user-roles.show', $role) }}" class="text-blue-600 hover:text-blue-800 font-semibold mr-3">
                                                    View
                                                </a>
                                                <a href="{{ route('user-roles.edit', $role) }}" class="text-yellow-600 hover:text-yellow-800 font-semibold mr-3">
                                                    Edit
                                                </a>
                                                <form action="{{ route('user-roles.destroy', $role) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this role?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $roles->links() }}
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <p>No roles found.</p>
                        @if (auth()->user()->hasPermission('system.manage.roles'))
                            <a href="{{ route('user-roles.create') }}" class="text-blue-500 hover:text-blue-700 font-medium">
                                Create your first role
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
