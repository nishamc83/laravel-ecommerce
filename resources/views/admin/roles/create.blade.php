@extends('layouts.admin')

@section('admin-content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Add Role</h1>

    <form action="{{ route('admin.roles.store') }}" method="POST">
        @csrf

        <!-- Role Name -->
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Role Name</label>
            <input type="text" name="name" class="w-full border px-3 py-2 rounded" required>
        </div>

        <!-- Permissions -->
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Assign Permissions</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach($permissions as $permission)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}">

                        <span>{{ $permission->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                Save Role
            </button>
        </div>
    </form>
</div>
@endsection
