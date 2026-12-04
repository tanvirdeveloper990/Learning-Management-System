@extends('user.layouts.app')

@section('title', 'My Shop Orders')

@section('content')

<div class="content-header px-4 py-4">
    <div class="container mx-auto">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-4">
            <h1 class="text-2xl font-bold text-gray-800 mb-2 md:mb-0">My Shop Orders</h1>
            <nav class="text-gray-500 text-sm">
                <ol class="flex space-x-2">
                    <li><a href="{{ route('dashboard') }}" class="hover:text-gray-700">Home</a></li>
                    <li>/</li>
                    <li class="text-gray-700 font-semibold">My Shop Orders</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="content px-4 py-4">
    <div class="container mx-auto">

        <div class="bg-white rounded-2xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Order ID</th>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Payment</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold text-gray-800">#{{ $order->order_id ?? $order->id }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        @php $firstItem = $order->orderItems->first(); @endphp
                                        @if ($firstItem && $firstItem->product && $firstItem->product->featured_image_1)
                                            <img src="{{ Storage::url($firstItem->product->featured_image_1) }}" class="w-10 h-10 rounded object-cover">
                                        @endif
                                        <div>
                                            <div class="font-medium text-gray-800">{{ $firstItem->product->name ?? 'N/A' }}</div>
                                            @if ($order->orderItems->count() > 1)
                                                <span class="text-xs text-gray-400">+{{ $order->orderItems->count() - 1 }} more item(s)</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-semibold">{{ currency() }}{{ number_format($order->total, 2) }}</td>
                                <td class="px-4 py-3">
                                    @if ($order->payment_status === 'paid')
                                        <span class="px-2 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">Paid</span>
                                    @else
                                        <span class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">Pending</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-700',
                                            'processing' => 'bg-blue-100 text-blue-700',
                                            'on_the_way' => 'bg-purple-100 text-purple-700',
                                            'completed' => 'bg-green-100 text-green-700',
                                            'cancelled' => 'bg-red-100 text-red-700',
                                        ];
                                        $color = $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span class="px-2 py-1 rounded-full {{ $color }} text-xs font-semibold capitalize">{{ str_replace('_',' ',$order->status) }}</span>
                                </td>
                                <td class="px-4 py-3 text-gray-500">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('user.shop-orders.show', $order->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                                    <i class="fas fa-store fa-2x mb-2 block"></i>
                                    এখনো কোনো শপ অর্ডার নেই।
                                    <a href="{{ route('shop') }}" class="text-indigo-600 font-semibold">শপ দেখুন</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">{{ $orders->links() }}</div>

    </div>
</section>

@endsection