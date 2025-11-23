<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard view.
     */
    public function index()
    {
        $menuItems = \App\Models\MenuItem::all();
        $categories = \App\Models\Category::all();
        $orders = \App\Models\Order::with(['menuItem', 'category'])->latest()->get();
        return view('dashboard', compact('menuItems', 'categories', 'orders'));
    }
}
