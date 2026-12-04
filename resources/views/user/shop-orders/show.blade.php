@extends('user.layouts.app')

@section('title', 'Shop Order Details')

@section('content')

<div class="content-header px-4 py-4">
    <div class="container mx-auto">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-4">
            <h1 class="text-2xl font-bold text-gray-800 mb-2 md:mb-0">Order #{{ $order->order_id ?? $order->id }}</h1>
            <a href="{{ route('user.shop-orders.index') }}" class="text-indigo-600 hover:underline text-sm">
                <i class="fas fa-angle-left me-1"></i> Back to My Shop Orders
            </a>
        </div>
    </div>
</div>

<section class="content px-4 py-4">
    <div class="container mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Order Items -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow p-5">
            <h3 class="font-semibold text-gray-800 mb-4">Product Item(s)</h3>

            <div class="space-y-4">
                @foreach ($order->orderItems as $item)
                    @php
                        $variant = null;
                        if ($item->product_variant_id) {
                            $decoded = json_decode($item->product_variant_id, true);
                            if (is_array($decoded)) $variant = $decoded;
                        }
                    @endphp
                    <div class="flex items-center gap-4 border border-gray-100 rounded-xl p-3">
                        @if ($item->product && $item->product->featured_image_1)
                            <img src="{{ Storage::url($item->product->featured_image_1) }}" class="w-16 h-16 rounded-lg object-cover">
                        @endif
                        <div class="flex-1">
                            <div class="font-semibold text-gray-800">{{ $item->product->name ?? 'Product Removed' }}</div>
                            <div class="text-sm text-gray-500">
                                Qty: {{ $item->quantity }} × {{ currency() }}{{ number_format($item->price, 2) }}
                                @if ($variant && !empty($variant['color']))
                                    <span class="ml-2">| Color: {{ $variant['color'] }}</span>
                                @endif
                                @if ($variant && !empty($variant['size']))
                                    <span class="ml-2">| Size: {{ $variant['size'] }}</span>
                                @endif
                            </div>
                        </div>

                        @if ($item->product)
                            <a href="{{ route('product.single', $item->product->slug) }}" target="_blank" class="text-xs px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200">
                                View Product
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-2xl shadow p-5 h-fit">
            <h3 class="font-semibold text-gray-800 mb-4">Order Summary</h3>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Payment Status</span>
                    @if ($order->payment_status === 'paid')
                        <span class="text-green-600 font-semibold">Paid</span>
                    @else
                        <span class="text-yellow-600 font-semibold">Pending</span>
                    @endif
                </div>
                <div class="flex justify-between"><span class="text-gray-500">Order Status</span><span class="capitalize font-semibold">{{ str_replace('_',' ',$order->status) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Payment Method</span><span class="capitalize font-semibold">{{ $order->payment_method }}</span></div>
                @if ($order->delivery_area)
                    <div class="flex justify-between"><span class="text-gray-500">Delivery Area</span><span class="font-semibold">{{ $order->delivery_area }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Delivery Charge</span><span class="font-semibold">{{ currency() }}{{ number_format($order->delivery_charge, 2) }}</span></div>
                @endif
                @if ($order->coupon)
                    <div class="flex justify-between"><span class="text-gray-500">Coupon Discount</span><span class="font-semibold text-red-500">- {{ currency() }}{{ number_format($order->coupon, 2) }}</span></div>
                @endif
                @if ($order->used_point)
                    <div class="flex justify-between"><span class="text-gray-500">Points Used</span><span class="font-semibold text-red-500">- {{ currency() }}{{ number_format($order->used_point, 2) }}</span></div>
                @endif
                <hr class="my-2">
                <div class="flex justify-between text-base"><span class="font-bold">Total</span><span class="font-bold text-indigo-600">{{ currency() }}{{ number_format($order->total, 2) }}</span></div>
                <hr class="my-2">
                <div><span class="text-gray-500">Delivery Address</span><p class="font-medium mt-1">{{ $order->address }}</p></div>
                <hr class="my-2">
                <div class="flex justify-between"><span class="text-gray-500">Order Date</span><span>{{ $order->created_at->format('d M Y, h:i A') }}</span></div>
            </div>
        </div>

    </div>
</section>

@endsection