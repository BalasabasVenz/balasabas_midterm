<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['menuItem', 'category'])->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'category_id' => 'nullable|exists:categories,id',
            'quantity' => 'required|integer|min:1',
        ]);
        Order::create($validated);
        return redirect()->route('dashboard')->with('success', 'Order placed successfully!');
    }
}
