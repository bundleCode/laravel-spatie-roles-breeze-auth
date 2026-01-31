<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Roles') }}
            </h2>
            @can('create roles')
                <a class="bg-gray-700 text-white px-4 py-2 rounded-md" href="{{ route('roles.create') }}">Create</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash-message type='success' message="{{ session('success') }}" />

            <div class="bg-white overflow-hidden shadow-sm">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full border border-gray-200 rounded-t-lg">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-2 text-left text-sm font-semibold text-gray-600">#</th>
                                <th class="px-6 py-2 text-left text-sm font-semibold text-gray-600">Role Name</th>
                                <th class="px-6 py-2 text-left text-sm font-semibold text-gray-600">Permissions</th>
                                <th class="px-6 py-2 text-center text-sm font-semibold text-gray-600">Created at</th>
                                <th class="px-6 py-2 text-center text-sm font-semibold text-gray-600">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($roles as $role)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-2 text-sm text-gray-600">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-2 text-sm text-gray-600">{{ $role->name }}</td>
                                    <td class="px-6 py-2 text-sm text-gray-600">
                                        {{ $role->permissions->pluck('name')->implode(', ') }}</td>
                                    <td class="px-6 py-2 text-sm text-gray-600 text-center">
                                        {{ $role->created_at->format('d M, Y') }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-600 text-center">
                                        <div class="inline-flex gap-1">
                                            @can('edit roles')
                                                <a class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1.5 rounded-md"
                                                    href="{{ route('roles.edit', $role->id) }}">Edit</a>
                                            @endcan
                                            @can('delete roles')
                                                <form action="{{ route('roles.delete', $role->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="bg-red-500 hover:bg-red-700 text-white px-3 py-1.5 rounded-md"
                                                        onclick="return confirm('Are you sure?')">Delete</button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-gray-600 text-center">No data found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $roles->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
