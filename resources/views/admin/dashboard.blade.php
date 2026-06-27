@extends('layouts.admin')

@section('title', 'Dashboard - ShopAdmin')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white/5 border border-white/5 rounded-xl p-5">
        <p class="text-gray-500 text-sm">Total Sales</p>
        <p class="text-2xl font-bold">${{ number_format($stats['total_sales'] ?? 0, 2) }}</p>
    </div>
    <div class="bg-white/5 border border-white/5 rounded-xl p-5">
        <p class="text-gray-500 text-sm">Total Orders</p>
        <p class="text-2xl font-bold">{{ $stats['total_orders'] ?? 0 }}</p>
    </div>
    <div class="bg-white/5 border border-white/5 rounded-xl p-5">
        <p class="text-gray-500 text-sm">Total Customers</p>
        <p class="text-2xl font-bold">{{ $stats['total_customers'] ?? 0 }}</p>
    </div>
    <div class="bg-white/5 border border-white/5 rounded-xl p-5">
        <p class="text-gray-500 text-sm">Total Products</p>
        <p class="text-2xl font-bold">{{ $stats['total_products'] ?? 0 }}</p>
    </div>
</div>

<div class="bg-gradient-to-r from-[#6c5ce7]/10 to-[#a29bfe]/10 border border-[#6c5ce7]/20 rounded-2xl p-8 text-center mb-8">
    <h2 class="text-2xl font-bold">Welcome to ShopAdmin</h2>
    <p class="text-gray-400 mt-2">You are logged in as {{ Auth::user()->name ?? 'Admin' }}</p>
</div>

<div class="bg-white/5 border border-white/5 rounded-xl overflow-hidden">
    <div class="p-5 border-b border-white/5 flex justify-between items-center">
        <h3 class="font-semibold">Recent Orders</h3>
        <a href="{{ url('/admin/orders') }}" class="text-sm text-[#a29bfe] hover:text-white transition">View All →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full admin-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders ?? [] as $order)
                <tr>
                    <td class="font-medium">#{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? 'Guest' }}</td>
                    <td>${{ number_format($order->total, 2) }}</td>
                    <td>
                        <span class="status-badge {{ strtolower($order->status) }}">
                            {{ $order->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-gray-500 py-8">No orders found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection