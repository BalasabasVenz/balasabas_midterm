@extends('layouts.app')

@section('title', 'Menu')

@section('content')
<div class="flex flex-col gap-6 p-6">
    <!-- Add Menu Item Button -->
    <button onclick="document.getElementById('addMenuItemForm').classList.toggle('hidden')" class="mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Add Menu
    </button>

    <!-- Add Menu Item Form (hidden by default) -->
    <div id="addMenuItemForm" class="hidden mb-6 bg-white p-6 rounded-xl shadow">
        <form method="POST" action="{{ route('menu-items.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Name</label>
                <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name') }}" required>
                @error('name')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Price</label>
                <input type="number" step="0.01" name="price" class="w-full border rounded p-2" value="{{ old('price') }}" required>
                @error('price')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Category</label>
                <select name="category_id" class="w-full border rounded p-2">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="mt-4 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Submit</button>
        </form>
    </div>

    <!-- Menu Items Table -->
    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($menuItems as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">₱{{ number_format($item->price, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->category?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap flex gap-2">
                            <!-- Edit Button -->
                            <button type="button" onclick="openEditModal({{ $item->id }}, '{{ $item->name }}', '{{ $item->price }}', '{{ $item->category_id }}')" class="px-3 py-1 bg-yellow-500 text-white rounded">Edit</button>
                            <!-- Delete Button with Confirmation -->
                            <form method="POST" action="{{ route('menu-items.destroy', $item) }}" onsubmit="return confirm('Are you sure you want to delete this item?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md mx-auto">
            <h2 class="text-xl font-bold mb-4">Edit Menu</h2>
            <form id="editMenuItemForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="edit_id">
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Name</label>
                    <input type="text" name="name" id="edit_name" class="w-full border rounded p-2" required>
                    @error('name')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Price</label>
                    <input type="number" step="0.01" name="price" id="edit_price" class="w-full border rounded p-2" required>
                    @error('price')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Category</label>
                    <select name="category_id" id="edit_category_id" class="w-full border rounded p-2">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function openEditModal(id, name, price, categoryId) {
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_category_id').value = categoryId;
            document.getElementById('editMenuItemForm').action = '/menu-items/' + id;
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
</div>
@endsection
