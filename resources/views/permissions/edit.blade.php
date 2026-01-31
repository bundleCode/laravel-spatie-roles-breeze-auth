<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Permissions/Edit') }}
            </h2>
            <a class="bg-gray-700 text-white px-4 py-2 rounded-md" href="{{ route('permissions.index') }}">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('permissions.update', $permission->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="" class="text-md font-medium">Name</label>
                            <div class="py-4">
                                <input type="text" placeholder="Enter Permission name"
                                    class="block w-full md:w-1/2 border border-gray-300 rounded-lg @error('name') border-red-500 @enderror"
                                    name="name" value="{{ old('name', $permission->name) }}">
                                @error('name')
                                    <span class="inline-block text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-md">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
