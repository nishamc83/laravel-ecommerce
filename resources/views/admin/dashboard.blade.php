<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg min-h-screen">
        <div class="p-6">
            <h1 class="text-xl font-bold text-gray-800 mb-6">Admin Dashboard</h1>
            <nav class="space-y-2">
                <a href="{{ route('admin.users.index') }}" class="block py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition">Users</a>
                <a href="{{ route('admin.products.index') }}" class="block py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition">Products</a>
                <a href="{{ route('admin.orders.index') }}" class="block py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition">Orders</a>
                <a href="{{ route('admin.roles.index') }}" class="block py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition">Roles & Permissions</a>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">
        <header class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-700">Dashboard</h2>
            <div>
                <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Logout</button>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- Users Card -->
            <div class="bg-white shadow rounded p-6">
                <h3 class="text-lg font-bold mb-4">Registered Users</h3>
                <p class="text-gray-600 mb-4">View all registered users and export to Excel.</p>
                <a href="{{ route('admin.users.export') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">Export Excel</a>
            </div>

            <!-- Products Card -->
            <div class="bg-white shadow rounded p-6">
                <h3 class="text-lg font-bold mb-4">Manage Products</h3>
                <p class="text-gray-600 mb-4">Add, Edit, Delete, and List products.</p>
                <a href="{{ route('admin.products.index') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Go to Products</a>
            </div>

            <!-- Orders Card -->
            <div class="bg-white shadow rounded p-6">
                <h3 class="text-lg font-bold mb-4">Orders</h3>
                <p class="text-gray-600 mb-4">View all orders placed by users.</p>
                <a href="{{ route('admin.orders.index') }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">View Orders</a>
            </div>

            <!-- Roles & Permissions Card -->
            <div class="bg-white shadow rounded p-6">
                <h3 class="text-lg font-bold mb-4">Roles & Permissions</h3>
                <p class="text-gray-600 mb-4">Manage users, roles, and permissions.</p>
                <a href="{{ route('admin.roles.index') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">Manage Roles</a>
            </div>

        </div>

        <!-- Table Example (Users List) -->
        <div class="mt-8 bg-white shadow rounded p-6">
            <h3 class="text-lg font-bold mb-4">Users List</h3>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <!-- Example Row -->
                    <!-- <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">John Doe</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">john@example.com</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">Admin</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit</a> |
                            <a href="#" class="text-red-600 hover:text-red-900">Delete</a>
                        </td>
                    </tr> -->
                    <!-- Repeat for all users -->
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>
