@extends('layouts.admin')

@section('title', 'Orders - ShopAdmin')
@section('page-title', 'Orders')
@section('breadcrumb', 'Orders Management')

@section('content')
<div class="bg-white/5 rounded-xl border border-white/5 overflow-hidden">
    <div class="p-5 border-b border-white/5">
        <h3 class="font-semibold">All Orders</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full admin-table">
            <thead class="bg-white/5 text-left text-xs text-gray-500">
                <tr>
                    <th class="px-5 py-3">Order</th>
                    <th class="px-5 py-3">Customer</th>
                    <th class="px-5 py-3">Date</th>
                    <th class="px-5 py-3">Total</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($orders as $order)
                <tr>
                    <td class="px-5 py-3 font-medium">#{{ $order->id }}</td>
                    <td class="px-5 py-3">{{ $order->user->name ?? 'Guest' }}</td>
                    <td class="px-5 py-3 text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
                    <td class="px-5 py-3">${{ number_format($order->total, 2) }}</td>
                    <td class="px-5 py-3">
                        <span class="status-badge {{ strtolower($order->status) }}">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <button onclick="viewOrder({{ $order->id }})" class="p-1.5 rounded-lg hover:bg-white/5 text-gray-400 hover:text-white transition">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-gray-500">No orders found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(isset($orders) && method_exists($orders, 'links'))
    <div class="p-5 border-t border-white/5">
        {{ $orders->links() }}
    </div>
    @endif
</div>

<script>
    function viewOrder(id) {
        alert('View order #' + id);
    }
</script>
@endsection