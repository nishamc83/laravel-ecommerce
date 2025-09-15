@extends('layouts.app')

@section('content')
<div class="flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-white rounded-lg shadow p-4 mr-6">
        <div class="mb-6">
            <h3 class="text-lg font-semibold">Admin</h3>
            <p class="text-sm text-gray-500">Manage the system</p>
        </div>


        <nav class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-50 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-100 font-medium' : '' }}">Dashboard</a>
            <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded hover:bg-gray-50 {{ request()->routeIs('admin.users.*') ? 'bg-gray-100 font-medium' : '' }}">Users</a>
            <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded hover:bg-gray-50 {{ request()->routeIs('admin.products.*') ? 'bg-gray-100 font-medium' : '' }}">Products</a>
            <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded hover:bg-gray-50 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-100 font-medium' : '' }}">Orders</a>
            <a href="{{ route('admin.roles.index') }}" class="block px-3 py-2 rounded hover:bg-gray-50 {{ request()->routeIs('admin.roles.*') ? 'bg-gray-100 font-medium' : '' }}">Roles</a>
        </nav>
    </aside>

    <!-- Main -->
    <section class="flex-1">
        @yield('admin-content')
    </section>
</div>
@endsection
