@extends('layouts.admin')

@section('title', 'Products - ShopAdmin')
@section('page-title', 'Products')
@section('breadcrumb', 'Products Management')

@section('content')
<div class="bg-white/5 rounded-xl border border-white/5 overflow-hidden">
    <div class="p-5 border-b border-white/5 flex justify-between items-center">
        <h3 class="font-semibold">All Products</h3>
        <button onclick="showCreateProduct()" class="px-4 py-2 bg-gradient-to-r from-[#6c5ce7] to-[#a29bfe] rounded-lg text-white text-sm font-medium hover:shadow-lg transition">
            <i class="fas fa-plus mr-2"></i> Add Product
        </button>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full admin-table">
            <thead class="bg-white/5 text-left text-xs text-gray-500">
                <tr>
                    <th class="px-5 py-3">Product</th>
                    <th class="px-5 py-3">Category</th>
                    <th class="px-5 py-3">Price</th>
                    <th class="px-5 py-3">Stock</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($products as $product)
                <tr>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center overflow-hidden">
                                @if($product->image)
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-box text-gray-500"></i>
                                @endif
                            </div>
                            <span>{{ $product->name }}</span>
                        </div>
                    </td>
                    <td class="px-5 py-3">{{ $product->category->name ?? 'N/A' }}</td>
                    <td class="px-5 py-3">${{ number_format($product->price, 2) }}</td>
                    <td class="px-5 py-3">
                        <span class="{{ $product->stock > 10 ? 'text-green-400' : ($product->stock > 0 ? 'text-yellow-400' : 'text-red-400') }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button onclick="editProduct({{ $product->id }})" class="p-1.5 rounded-lg hover:bg-white/5 text-gray-400 hover:text-white transition">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg hover:bg-red-500/10 text-gray-400 hover:text-red-400 transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-gray-500">No products found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Create Product Modal -->
<div id="createProductModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-[#1a1a2e] rounded-xl p-6 max-w-md w-full mx-4 border border-white/5 max-h-[90vh] overflow-y-auto">
        <h3 class="text-xl font-bold mb-4">Add New Product</h3>
        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Product Name</label>
                    <input type="text" name="name" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Category</label>
                    <select name="category_id" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Price</label>
                    <input type="number" name="price" step="0.01" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Old Price (Optional)</label>
                    <input type="number" name="old_price" step="0.01" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]">
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Stock</label>
                    <input type="number" name="stock" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]"></textarea>
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Image URL</label>
                    <input type="text" name="image" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]" placeholder="https://example.com/image.jpg">
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="hideCreateProduct()" class="flex-1 px-4 py-2 bg-white/5 rounded-lg text-gray-400 hover:bg-white/10 transition">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-gradient-to-r from-[#6c5ce7] to-[#a29bfe] rounded-lg text-white font-medium hover:shadow-lg transition">Create</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function showCreateProduct() {
        document.getElementById('createProductModal').classList.remove('hidden');
    }
    function hideCreateProduct() {
        document.getElementById('createProductModal').classList.add('hidden');
    }
    function editProduct(id) {
        alert('Edit product ' + id);
    }
</script>
@endsection