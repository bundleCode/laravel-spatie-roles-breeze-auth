<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Roles/edit') }}
            </h2>
            <a class="bg-gray-700 text-white px-4 py-2 rounded-md" href="{{ route('roles.index') }}">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('roles.update', $role->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="" class="text-md font-medium">Name</label>
                            <div class="py-4">
                                <input type="text" placeholder="Enter Role name"
                                    class="block w-full md:w-1/2 border border-gray-300 rounded-lg @error('name') border-red-500 @enderror"
                                    name="name" value="{{ old('name', $role->name) }}">
                                @error('name')
                                    <span class="inline-block text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="py-3">
                                <label for="" class="block text-md font-medium">Permissions</label>
                                @if ($permissions->isNotEmpty())
                                    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-2 py-2">
                                        @foreach ($permissions as $permission)
                                            <label for="permission-{{ $permission->id }}"
                                                class="flex flex-wrap items-center gap-2 text-sm text-gray-700">
                                                <input
                                                    {{ $roleHasPermissions->contains($permission->name) ? 'checked' : '' }}
                                                    type="checkbox" name="permissions[]"
                                                    class="inline-block rounded border-gray-300 text-indigo-500 focus:text-indigo-500"
                                                    id="permission-{{ $permission->id }}"
                                                    value="{{ $permission->name }}" />
                                                {{ $permission->name }}
                                            </label>
                                        @endforeach
                                        @error('permissions')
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
