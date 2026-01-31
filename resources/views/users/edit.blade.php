<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Users/Edit') }}
            </h2>
            <a class="bg-gray-700 text-white px-4 py-2 rounded-md" href="{{ route('users.index') }}">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div>
                            {{-- Name & Email --}}
                            <div class="flex flex-col md:flex-row gap-3 w-full">
                                <div class="w-full md:w-1/2">
                                    <label for="name" class="text-md font-medium">User Name</label>
                                    <div class="py-2">
                                        <input type="text" placeholder="Enter User Name" id="name"
                                            class="w-full border border-gray-300 rounded-lg @error('name') border-red-500 @enderror"
                                            name="name" value="{{ old('name', $user->name) }}">
                                        @error('name')
                                            <span class="inline-block text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="w-full md:w-1/2">
                                    <label for="email" class="text-md font-medium">User Email</label>
                                    <div class="py-2">
                                        <input type="email" placeholder="Enter User Email" id="email"
                                            class="w-full border border-gray-300 rounded-lg @error('email') border-red-500 @enderror"
                                            name="email" value="{{ old('email', $user->email) }}">
                                        @error('email')
                                            <span class="inline-block text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="py-3">
                                <label for="" class="block text-md font-medium">Roles</label>
                                @if ($roles->isNotEmpty())
                                    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-2 py-2">
                                        @foreach ($roles as $role)
                                            <label for="role-{{ $role->id }}"
                                                class="flex flex-wrap items-center gap-2 text-sm text-gray-700">
                                                <input {{ $hasRoles->contains($role->name) ? 'checked' : '' }}
                                                    type="checkbox" name="roles[]"
                                                    class="inline-block rounded border-gray-300 text-indigo-500 focus:text-indigo-500"
                                                    id="role-{{ $role->id }}" value="{{ $role->name }}" />
                                                {{ $role->name }}
                                            </label>
                                        @endforeach
                                        @error('roles')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endif
                            </div>
                            <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-md">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
