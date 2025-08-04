@extends('layouts   ')
@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-blue-800 text-white p-4">
            <h1 class="text-2xl font-bold mb-8">Tent Admin Panel</h1>
            <nav>
                <ul class="space-y-2">
                    <li>
                        <a href="#" class="flex items-center p-2 rounded hover:bg-blue-700">
                            <i class="fas fa-tachometer-alt mr-3"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="#products" class="flex items-center p-2 rounded bg-blue-700">
                            <i class="fas fa-campground mr-3"></i>
                            Tent Products
                        </a>
                    </li>
                    <li>
                        <a href="#categories" class="flex items-center p-2 rounded hover:bg-blue-700">
                            <i class="fas fa-tags mr-3"></i>
                            Tent Categories
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <!-- Header -->
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h2 class="text-xl font-semibold">Tent Management System</h2>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <img src="https://via.placeholder.com/40" alt="User" class="rounded-full mr-2">
                        <span>Admin</span>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <main class="p-6">
                <!-- Products Section -->
                <section id="products" class="mb-8">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold">Tent Products</h2>
                        <button id="addProductBtn" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>Add Tent Product
                        </button>
                    </div>

                    <!-- Add Product Modal -->
                    <div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
                        <div class="bg-white p-6 rounded-lg w-full max-w-md">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold">Add New Tent Product</h3>
                                <button id="closeProductModal" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <form id="productForm" action="/admin/products" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-gray-700 mb-2">Product Name</label>
                                    <input type="text" name="name" class="w-full px-3 py-2 border rounded" required>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-gray-700 mb-2">Description</label>
                                    <textarea name="description" class="w-full px-3 py-2 border rounded" rows="3" required></textarea>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-gray-700 mb-2">Price ($)</label>
                                    <input type="number" name="price" step="0.01" class="w-full px-3 py-2 border rounded" required>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-gray-700 mb-2">Category</label>
                                    <select name="category_id" class="w-full px-3 py-2 border rounded" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-gray-700 mb-2">Product Image</label>
                                    <input type="file" name="image" class="w-full px-3 py-2 border rounded" required>
                                </div>
                                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                                    Save Product
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Products Table -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <table class="min-w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($products as $product)
                                <tr>
                                    <td class="px-6 py-4">{{ $product->id }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-10 h-10 rounded mr-3">
                                            <div>
                                                <div class="font-medium">{{ $product->name }}</div>
                                                <div class="text-sm text-gray-500">{{ Str::limit($product->description, 50) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">{{ $product->category->name }}</td>
                                    <td class="px-6 py-4">${{ number_format($product->price, 2) }}</td>
                                    <td class="px-6 py-4">
                                        <a href="/admin/products/{{ $product->id }}/edit" class="text-blue-600 hover:text-blue-800 mr-3">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="/admin/products/{{ $product->id }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Categories Section -->
                <section id="categories" class="mb-8">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold">Tent Categories</h2>
                        <button id="addCategoryBtn" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>Add Category
                        </button>
                    </div>

                    <!-- Add Category Modal -->
                    <div id="categoryModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
                        <div class="bg-white p-6 rounded-lg w-full max-w-md">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold">Add New Tent Category</h3>
                                <button id="closeCategoryModal" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <form id="categoryForm" action="/admin/categories" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-gray-700 mb-2">Category Name</label>
                                    <input type="text" name="name" class="w-full px-3 py-2 border rounded" required>
                                </div>
                                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                                    Save Category
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Categories Table -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <table class="min-w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Products</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($categories as $category)
                                <tr>
                                    <td class="px-6 py-4">{{ $category->id }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $category->name }}</td>
                                    <td class="px-6 py-4">{{ $category->products->count() }}</td>
                                    <td class="px-6 py-4">
                                        <a href="/admin/categories/{{ $category->id }}/edit" class="text-blue-600 hover:text-blue-800 mr-3">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="/admin/categories/{{ $category->id }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script>
        // Product Modal Toggle
        document.getElementById('addProductBtn').addEventListener('click', function() {
            document.getElementById('productModal').classList.remove('hidden');
        });

        document.getElementById('closeProductModal').addEventListener('click', function() {
            document.getElementById('productModal').classList.add('hidden');
        });

        // Category Modal Toggle
        document.getElementById('addCategoryBtn').addEventListener('click', function() {
            document.getElementById('categoryModal').classList.remove('hidden');
        });

        document.getElementById('closeCategoryModal').addEventListener('click', function() {
            document.getElementById('categoryModal').classList.add('hidden');
        });

        // Close modals when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target === document.getElementById('productModal')) {
                document.getElementById('productModal').classList.add('hidden');
            }
            if (event.target === document.getElementById('categoryModal')) {
                document.getElementById('categoryModal').classList.add('hidden');
            }
        });
        fetch('/dashboard')
  .then(response => response.text()) // Get as HTML
  .then(html => {
    document.body.innerHTML = html
  })
    </script>
</body>
</html>

@endsection