@extends('admin.layouts.app')
@section('title', 'Ebook Order #' . $order->order_id)

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-lg rounded-3">
        <div class="card-header d-flex justify-content-between align-items-center text-white" style="background:linear-gradient(135deg,#2563eb,#7c3aed);">
            <h5 class="mb-0"><i class="fa fa-book me-2"></i>Ebook Order #{{ $order->order_id }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.ebook-orders.edit', $order->id) }}" class="btn btn-light btn-sm"><i class="fa fa-edit me-1"></i> Edit</a>
                <a href="{{ route('admin.ebook-orders.index') }}" class="btn btn-outline-light btn-sm"><i class="fa fa-arrow-left me-1"></i> Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <h6 class="fw-bold text-muted small text-uppercase">Customer</h6>
                    <p class="mb-1"><strong>{{ $order->user->name ?? 'Guest' }}</strong></p>
                    <p class="mb-1 text-muted">{{ $order->user->phone ?? '—' }}</p>
                    <p class="mb-0 text-muted">{{ $order->address }}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold text-muted small text-uppercase">Order Info</h6>
                    <p class="mb-1">Status: <span class="badge bg-primary">{{ ucfirst($order->status) }}</span></p>
                    <p class="mb-1">Payment: <span class="badge bg-secondary">{{ ucfirst($order->payment_method) }}</span></p>
                    <p class="mb-0">Payment Status: <span class="badge bg-info">{{ ucfirst($order->payment_status) }}</span></p>
                </div>
            </div>

            <hr>

            <h6 class="fw-bold text-muted small text-uppercase mb-3">Books</h6>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr><th>Book</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'N/A' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ currency() }}{{ number_format($item->price,2) }}</td>
                        <td>{{ currency() }}{{ number_format($item->price * $item->quantity,2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-end">
                <div style="min-width:260px;">
                    <div class="d-flex justify-content-between mb-1"><span>Delivery Charge</span><span>{{ currency() }}{{ number_format($order->delivery_charge,2) }}</span></div>
                    <div class="d-flex justify-content-between mb-1"><span>Discount</span><span>- {{ currency() }}{{ number_format($order->coupon,2) }}</span></div>
                    <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-2"><span>Total</span><span>{{ currency() }}{{ number_format($order->total,2) }}</span></div>
                </div>
            </div>

            @if($order->notes)
            <hr>
            <h6 class="fw-bold text-muted small text-uppercase">Notes</h6>
            <p class="mb-0">{{ $order->notes }}</p>
            @endif
        </div>
    </div>
</div>
@endsection