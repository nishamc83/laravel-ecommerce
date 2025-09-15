@extends('layouts.admin')

@section('admin-content')
<div class="flex items-center justify-between mb-4">
    <h2 class="text-xl font-semibold">Users</h2>
    <a href="{{ route('admin.users.export') }}" class="px-4 py-2 bg-green-600 text-white rounded">Export Excel</a>
</div>

<div class="bg-white rounded shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Joined</th>
            </tr>
        </thead>

        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($users as $user)
            <tr>
                <td class="px-6 py-4 text-sm">{{ $user->id }}</td>
                <td class="px-6 py-4 text-sm">{{ $user->username ?? $user->name }}</td>
                <td class="px-6 py-4 text-sm">{{ $user->email }}</td>
                <td class="px-6 py-4 text-sm">{{ $user->phone }}</td>
                <td class="px-6 py-4 text-sm text-right">{{ $user->created_at->format('d M, Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="p-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
