@extends('layouts.admin')

@section('title', 'Categories - ShopAdmin')
@section('page-title', 'Categories')
@section('breadcrumb', 'Categories Management')

@section('content')
<div class="bg-white/5 rounded-xl border border-white/5 overflow-hidden">
    <div class="p-5 border-b border-white/5 flex justify-between items-center">
        <h3 class="font-semibold">All Categories</h3>
        <button onclick="showCreateCategory()" class="px-4 py-2 bg-gradient-to-r from-[#6c5ce7] to-[#a29bfe] rounded-lg text-white text-sm font-medium hover:shadow-lg transition">
            <i class="fas fa-plus mr-2"></i> Add Category
        </button>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full admin-table">
            <thead class="bg-white/5 text-left text-xs text-gray-500">
                <tr>
                    <th class="px-5 py-3">Name</th>
                    <th class="px-5 py-3">Slug</th>
                    <th class="px-5 py-3">Products</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($categories as $category)
                <tr>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: {{ $category->color ?? '#6c5ce7' }}20; color: {{ $category->color ?? '#6c5ce7' }}">
                                <i class="fas {{ $category->icon ?? 'fa-tag' }}"></i>
                            </div>
                            <span>{{ $category->name }}</span>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-400">{{ $category->slug }}</td>
                    <td class="px-5 py-3">{{ $category->products_count ?? 0 }}</td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button onclick="editCategory({{ $category->id }})" class="p-1.5 rounded-lg hover:bg-white/5 text-gray-400 hover:text-white transition">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete this category?')">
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
                    <td colspan="4" class="px-5 py-8 text-center text-gray-500">No categories found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Create Category Modal -->
<div id="createCategoryModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-[#1a1a2e] rounded-xl p-6 max-w-md w-full mx-4 border border-white/5">
        <h3 class="text-xl font-bold mb-4">Add New Category</h3>
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Category Name</label>
                    <input type="text" name="name" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Icon (Font Awesome class)</label>
                    <input type="text" name="icon" value="fa-tag" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]">
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Color</label>
                    <input type="color" name="color" value="#6c5ce7" class="w-full h-12 bg-white/5 border border-white/10 rounded-lg cursor-pointer">
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="hideCreateCategory()" class="flex-1 px-4 py-2 bg-white/5 rounded-lg text-gray-400 hover:bg-white/10 transition">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-gradient-to-r from-[#6c5ce7] to-[#a29bfe] rounded-lg text-white font-medium hover:shadow-lg transition">Create</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function showCreateCategory() {
        document.getElementById('createCategoryModal').classList.remove('hidden');
    }
    function hideCreateCategory() {
        document.getElementById('createCategoryModal').classList.add('hidden');
    }
    function editCategory(id) {
        alert('Edit category ' + id);
    }
</script>
@endsection