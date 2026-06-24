<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen font-sans">

    <div class="max-w-6xl mx-auto p-6">
        <header class="mb-8 border-b border-gray-800 pb-4">
            <h1 class="text-3xl font-bold tracking-tight text-purple-400">System Inventory Management</h1>
            <p class="text-gray-400 text-sm mt-1">Connected to Java Spring Boot Microservice REST API</p>
        </header>
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 mb-8 shadow-lg">
    <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
        <span class="w-2 h-5 bg-purple-500 rounded-sm inline-block"></span>
        Add New Inventory Stock Item
    </h2>

    <form action="/products/add" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Product ID</label>
            <input type="number" name="id" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-purple-500">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Product Name</label>
            <input type="text" name="name" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-purple-500">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Price (PHP)</label>
            <input type="number" step="0.01" name="price" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-purple-500">
</div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Initial Stock</label>
            <input type="number" name="stock" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-purple-500">
        </div>
        <div class="md:col-span-4 flex justify-end mt-2">
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-6 py-2.5 rounded-lg transition duration-150 shadow-md cursor-pointer">
                Save to Database
            </button>
        </div>
    </form>
</div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($products as $product)
                <div class="bg-gray-800 border border-gray-700 rounded-xl p-5 shadow-lg transition hover:border-purple-500 duration-200">
                    <div class="flex justify-between items-start mb-4">
                        <span class="bg-gray-700 text-xs text-purple-300 font-semibold px-2.5 py-1 rounded-md">ID: #{{ $product['id'] }}</span>
                        
                        <span class="text-xs {{ $product['stock'] > 5 ? 'text-green-400' : 'text-red-400 font-medium' }}">
                            
                            Stock: {{ $product['stock'] }} units
                        </span>
                        
                    </div>
                    
                    <h3 class="text-lg font-bold text-white mb-2">{{ $product['name'] }}</h3>
                    
                    <div class="mt-4 flex justify-between items-center border-t border-gray-700 pt-3">
                        <span class="text-xs text-gray-400 uppercase tracking-wider">Unit Price</span>
                        <span class="text-xl font-extrabold text-green-400">₱{{ number_format($product['price'], 2) }}</span>
                    </div>
                    <td class="mt-4 flex justify-end">
                        <form action="/products/{{ $product['id'] }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
        class="text-red-500 hover:text-red-400 text-lg transition-all duration-300 ease-out hover:scale-110 active:scale-95 focus:outline-none filter hover:drop-shadow-[0_0_8px_rgba(239,68,68,0.8)]"
        title="Delete Item">
    🗑
                        
</button>

                        </form>
                    
                </div>
            @empty
                <div class="col-span-3 text-center py-12 bg-gray-800 rounded-xl border border-dashed border-gray-700">
                    <p class="text-gray-400">No products found. Is your Java backend running?</p>
                </div>
            @endforelse
        </div>
        
    </div>
@if(session('success'))
    <div id="toast-notification" 
         class="fixed top-5 right-5 z-50 flex items-center gap-3 bg-gray-900/90 border border-purple-500/50 text-white px-5 py-4 rounded-xl shadow-[0_0_20px_rgba(168,85,247,0.3)] backdrop-blur-md translate-x-full opacity-0 transition-all duration-500 ease-out">
        <div class="flex items-center justify-center bg-purple-500/20 text-purple-400 w-8 h-8 rounded-lg text-lg">
            ✨
        </div>
        <div>
            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">System Alert</p>
            <p class="text-sm font-medium text-gray-200">{{ session('success') }}</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toast = document.getElementById('toast-notification');
            
            if (toast) {
                // 1. Slide in and fade the toast into view smoothly
                setTimeout(() => {
                    toast.classList.remove('translate-x-full', 'opacity-0');
                }, 100);

                // 2. Slide out and hide it automatically after 4 seconds
                setTimeout(() => {
                    toast.classList.add('translate-x-full', 'opacity-0');
                }, 4000);
            }
        });
    </script>
@endif
</body>
</html>