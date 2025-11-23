@extends('layouts.app')

@section('title', 'Categories Management')

@section('content')
<div class="flex flex-col gap-6 p-6">
    <!-- Success/Error Notification -->
    @if(session('success'))
        <div class="mb-4 flex items-center p-4 bg-green-100 border border-green-300 text-green-800 rounded shadow">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 flex items-center p-4 bg-red-100 border border-red-300 text-red-800 rounded shadow">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="mb-4 flex items-start p-4 bg-red-100 border border-red-300 text-red-800 rounded shadow">
            <svg class="w-5 h-5 mr-2 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Add Category Button -->
    <button onclick="document.getElementById('addCategoryForm').classList.toggle('hidden')" class="mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Add Category
    </button>

    <!-- Add Category Form (hidden by default) -->
    <div id="addCategoryForm" class="hidden mb-6 bg-white dark:bg-zinc-900 p-6 rounded-xl shadow">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Name</label>
                <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name') }}" required>
                @error('name')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="mt-4 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Submit</button>
        </form>
    </div>

    <!-- Categories Table -->
    <div class="overflow-x-auto bg-white dark:bg-zinc-900 rounded-xl shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 dark:bg-zinc-800">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Menu Items Count</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-zinc-900 divide-y divide-gray-200">
                @foreach($categories as $category)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $category->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $category->menu_items_count ?? $category->menuItems->count() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap flex gap-2">
                            <!-- Edit Button -->
                            <button type="button" class="px-3 py-1 bg-yellow-500 text-white rounded" onclick="openEditCategoryModal({{ $category->id }}, '{{ $category->name }}')">Edit</button>
                            <!-- Delete Button -->
                            <form method="POST" action="{{ route('categories.destroy', $category->id) }}" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Edit Modal (outside loop) -->
    <div id="editCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md mx-auto">
            <h2 class="text-xl font-bold mb-4">Edit Category</h2>
            <form id="editCategoryForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="edit_category_id">
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Name</label>
                    <input type="text" name="name" id="edit_category_name" class="w-full border rounded p-2" required>
                    @error('name')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeEditCategoryModal()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function openEditCategoryModal(id, name) {
            document.getElementById('editCategoryModal').classList.remove('hidden');
            document.getElementById('edit_category_id').value = id;
            document.getElementById('edit_category_name').value = name;
            document.getElementById('editCategoryForm').action = '/categories/' + id;
        }
        function closeEditCategoryModal() {
            document.getElementById('editCategoryModal').classList.add('hidden');
        }
    </script>
</div>
@endsection
