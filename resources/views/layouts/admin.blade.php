<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow px-4 py-6">
            <h2 class="text-lg font-bold mb-4">Admin Panel</h2>
            <ul class="space-y-2">
                <li><a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a></li>
                <li><a href="{{ route('categories.index') }}" class="text-blue-600 hover:underline">Categories</a></li>
                <li><a href="{{ route('products.index') }}" class="text-blue-600 hover:underline">Products</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
