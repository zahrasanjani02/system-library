<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Staff: {{ $staff->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Back Button --}}
            <div class="mb-6">
                <a href="{{ route('staff.index') }}" class="text-blue-500 hover:text-blue-700">
                    ← Back to Staff
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('staff.update', $staff->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Full Name --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $staff->name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                          focus:border-indigo-500 focus:ring-indigo-500" required>
                            @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" value="{{ old('email', $staff->email) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                          focus:border-indigo-500 focus:ring-indigo-500" required>
                            @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- New Password --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">New Password (optional)</label>
                            <input type="password" name="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                        focus:border-indigo-500 focus:ring-indigo-500">
                            <small class="text-gray-500">Leave blank if you don’t want to change password</small>
                            @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Confirm New Password --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                        focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        {{-- Role --}}
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700">Role</label>
                            <select name="role_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                                           focus:border-indigo-500 focus:ring-indigo-500" required>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" {{ $staff->role_id == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex items-center justify-end">
                            <a href="{{ route('staff.index') }}"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2">
                                Cancel
                            </a>
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Staff
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>