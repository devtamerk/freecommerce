<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $totalRevenue = Order::query()->sum('total_amount');
        $todayOrders = Order::query()->whereDate('created_at', now()->toDateString())->count();
        $pendingOrders = Order::query()->where('status', 'new')->count();

        return view('livewire.admin.dashboard', [
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
            'customerCount' => User::query()->where('is_admin', false)->count(),
            'orderCount' => Order::count(),
            'totalRevenue' => $totalRevenue,
            'todayOrders' => $todayOrders,
            'pendingOrders' => $pendingOrders,
            'latestOrders' => Order::query()->latest()->take(6)->get(),
        ])->layout('admin.layouts.app');
    }
}
