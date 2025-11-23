@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col gap-8 p-8 max-w-3xl mx-auto">
	<!-- Dashboard Stats -->
	<div class="grid grid-cols-3 gap-6">
		<div class="bg-white rounded-xl shadow p-6 flex flex-col items-center">
			<div class="text-3xl font-bold text-blue-600">{{ $menuItems->count() }}</div>
			<div class="text-gray-600 mt-2">Menu</div>
		</div>
		<div class="bg-white rounded-xl shadow p-6 flex flex-col items-center">
			<div class="text-3xl font-bold text-green-600">{{ $categories->count() }}</div>
			<div class="text-gray-600 mt-2">Categories</div>
		</div>
		<div class="bg-white rounded-xl shadow p-6 flex flex-col items-center">
			<div class="text-3xl font-bold text-purple-600">{{ $orders->count() }}</div>
			<div class="text-gray-600 mt-2">Order Records</div>
		</div>
	</div>

	<!-- Place Order Button -->
	<button onclick="document.getElementById('placeOrderForm').classList.toggle('hidden')" class="w-full mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold">
		Place Order
	</button>

	<!-- Place Order Form (hidden by default) -->
	<div id="placeOrderForm" class="hidden bg-white p-6 rounded-xl shadow max-w-md mx-auto">
		<form method="POST" action="{{ route('orders.store') }}" class="flex flex-col gap-4">
			@csrf
			<div>
				<label class="block mb-1 font-semibold">Category</label>
				<select name="category_id" id="orderCategory" class="w-full border rounded p-2">
					<option value="">Select Category</option>
					@foreach($categories as $cat)
						<option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
					@endforeach
				</select>
				@error('category_id')
					<div class="text-red-600 text-sm mt-1">{{ $message }}</div>
				@enderror
			</div>
			<div>
				<label class="block mb-1 font-semibold">Menu</label>
				<select name="menu_item_id" id="orderMenuItem" class="w-full border rounded p-2" required>
					<option value="">Select Menu</option>
					@foreach($menuItems as $item)
						<option value="{{ $item->id }}" data-category="{{ $item->category_id }}" {{ old('menu_item_id') == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
					@endforeach
				</select>
				@error('menu_item_id')
					<div class="text-red-600 text-sm mt-1">{{ $message }}</div>
				@enderror
			</div>
			<div>
				<label class="block mb-1 font-semibold">Quantity</label>
				<input type="number" name="quantity" min="1" class="w-full border rounded p-2" placeholder="Quantity" required>
				@error('quantity')
					<div class="text-red-600 text-sm mt-1">{{ $message }}</div>
				@enderror
			</div>
			<div class="flex justify-center">
				<button type="submit" class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700 font-semibold">Submit</button>
			</div>
		</form>
	</div>

	<!-- End of main dashboard content -->

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
	const categorySelect = document.getElementById('orderCategory');
	const menuItemSelect = document.getElementById('orderMenuItem');
	function filterMenuItems() {
		const selectedCategory = categorySelect.value;
		Array.from(menuItemSelect.options).forEach(option => {
			if (!option.value) return option.hidden = false;
			if (!selectedCategory || option.getAttribute('data-category') === selectedCategory) {
				option.hidden = false;
			} else {
				option.hidden = true;
			}
		});
		// If the selected menu item is hidden, reset selection
		if (menuItemSelect.selectedOptions.length && menuItemSelect.selectedOptions[0].hidden) {
			menuItemSelect.value = '';
		}
	}
	categorySelect.addEventListener('change', filterMenuItems);
	filterMenuItems();
});
</script>
@endpush

		</form>
	</div>

	<!-- Orders Table -->
	<div class="mt-8">
		<h2 class="text-xl font-bold mb-4">Order Records</h2>
		<div class="overflow-x-auto bg-white rounded-xl shadow">
			<table class="min-w-full divide-y divide-gray-200">
				<thead class="bg-gray-50">
					<tr>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Menu</th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
						<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ordered At</th>
					</tr>
				</thead>
				<tbody class="bg-white divide-y divide-gray-200">
					@forelse($orders as $order)
						<tr>
							<td class="px-6 py-4 whitespace-nowrap">{{ $order->menuItem->name ?? 'N/A' }}</td>
							<td class="px-6 py-4 whitespace-nowrap">{{ $order->category->name ?? 'N/A' }}</td>
							<td class="px-6 py-4 whitespace-nowrap">{{ $order->quantity }}</td>
							<td class="px-6 py-4 whitespace-nowrap">{{ $order->created_at->format('Y-m-d H:i') }}</td>
						</tr>
					@empty
						<tr>
							<td colspan="4" class="px-6 py-4 text-center text-gray-500">No orders found.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
</div>
@endsection
