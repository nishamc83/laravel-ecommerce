@extends('layouts.admin')

@section('admin-content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Roles</h1>
    <a href="{{ route('admin.roles.create') }}" class="px-4 py-2 bg-blue-500 text-white rounded">Add Role</a>

    <table class="w-full mt-4 border border-gray-200">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2 text-left">Role</th>
                <th class="border px-4 py-2 text-left">Permissions</th>
                <th class="border px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $role)
                <tr class="hover:bg-gray-50">
                    <td class="border px-4 py-2">{{ $role->name }}</td>
                    <td class="border px-4 py-2">
                        {{ $role->permissions->pluck('name')->join(', ') }}
                    </td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('admin.roles.edit', $role) }}" class="text-blue-600">Edit</a>
                        <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 ml-2" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
