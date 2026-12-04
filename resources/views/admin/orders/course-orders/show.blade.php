@extends('admin.layouts.app')
@section('title', 'Course Order #' . $order->order_id)

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap');
:root {
    --p1:#2563eb; --p2:#7c3aed; --p3:#ede9fe; --p4:#1e40af;
    --ink:#0f0e17; --muted:#6b6b8a; --border:#e4e1f5; --surface:#f4f2ff;
}
*{ font-family:'Sora',sans-serif; }
.mono{ font-family:'JetBrains Mono',monospace; }
.pg{ background:var(--surface); min-height:100vh; padding:28px 16px; }
.oc{ background:#fff; border:1px solid var(--border); border-radius:20px; overflow:hidden; box-shadow:0 4px 32px rgba(37,99,235,.07); max-width:960px; margin:0 auto; }
.oh{ background:linear-gradient(120deg,#1e3a8a 0%,#2563eb 55%,#7c3aed 100%); padding:22px 28px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; position:relative; overflow:hidden; }
.oh::after{ content:''; position:absolute; right:-40px; top:-40px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,.05); }
.oh-title{ color:#fff; font-size:18px; font-weight:700; margin:0; display:flex; align-items:center; gap:10px; }
.oh-icon{ width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:15px;color:#fff; }
.back-btn{ background:rgba(255,255,255,.15); color:#fff; border:1px solid rgba(255,255,255,.3); border-radius:10px; padding:8px 16px; font-size:13px; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:.15s; }
.back-btn:hover{ background:rgba(255,255,255,.25); color:#fff; }

.body-wrap{ padding:28px; }

.info-grid{ display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px; }
@media (max-width:640px){ .info-grid{ grid-template-columns:1fr; } }

.info-card{ background:var(--surface); border:1px solid var(--border); border-radius:14px; padding:18px 20px; }
.info-card h6{ font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.6px; color:var(--p4); margin-bottom:12px; display:flex; align-items:center; gap:6px; }
.info-row{ display:flex; justify-content:space-between; align-items:center; padding:6px 0; font-size:13.5px; }
.info-row .lbl{ color:var(--muted); }
.info-row .val{ font-weight:700; color:var(--ink); }

.pbadge{ display:inline-block;padding:3px 10px;border-radius:6px;font-size:11px;font-weight:700; }
.p-paid{ background:#dcfce7;color:#15803d; }
.p-unpaid{ background:#fee2e2;color:#991b1b; }
.p-pending{ background:#fef9c3;color:#854d0e; }

.sbadge{ display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:20px;font-size:11.5px;font-weight:700;white-space:nowrap; }
.s-pen{ background:#fef9c3;color:#854d0e; }
.s-pro{ background:#dbeafe;color:#1d4ed8; }
.s-otw{ background:#ccfbf1;color:#0f766e; }
.s-hol{ background:#ffedd5;color:#9a3412; }
.s-com{ background:#dcfce7;color:#15803d; }
.s-can{ background:#fee2e2;color:#991b1b; }

.free-badge{ display:inline-block;padding:3px 10px;border-radius:6px;font-size:11px;font-weight:700;background:#dcfce7;color:#15803d; }

.section-label{ font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.6px; color:var(--p4); margin-bottom:14px; display:flex; align-items:center; gap:6px; }

.tw{ overflow-x:auto; border:1px solid var(--border); border-radius:14px; }
table.ct{ width:100%; border-collapse:separate; border-spacing:0; }
table.ct thead th{ background:#f3f0fc; color:var(--p4); font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; padding:12px 16px; border-bottom:2px solid var(--border); white-space:nowrap; }
table.ct tbody td{ padding:14px 16px; font-size:13.5px; border-bottom:1px solid #f0edf9; }
table.ct tbody tr:last-child td{ border-bottom:none; }
.c-course-name{ font-weight:700; color:var(--ink); }
.c-price{ font-family:'JetBrains Mono',monospace; font-weight:600; color:var(--muted); }
.c-subtotal{ font-family:'JetBrains Mono',monospace; font-weight:700; color:var(--p2); }

.total-box{ display:flex; justify-content:flex-end; margin-top:18px; }
.total-inner{ min-width:280px; background:var(--surface); border:1px solid var(--border); border-radius:14px; padding:16px 20px; }
.total-row{ display:flex; justify-content:space-between; align-items:center; font-size:16px; font-weight:800; color:var(--ink); }
.total-row .amount{ font-family:'JetBrains Mono',monospace; color:var(--p2); }
</style>

<div class="pg">
<div class="oc">

    <div class="oh">
        <h5 class="oh-title">
            <span class="oh-icon"><i class="fa fa-graduation-cap"></i></span>
            Course Order <span class="mono">#{{ $order->order_id }}</span>
        </h5>
        <a href="{{ route('admin.course-orders.index') }}" class="back-btn">
            <i class="fa fa-arrow-left"></i> Back to Orders
        </a>
    </div>

    <div class="body-wrap">

        @php
            $sm = [
                'pending'    => ['cls'=>'s-pen','ico'=>'fa-clock'],
                'processing' => ['cls'=>'s-pro','ico'=>'fa-spinner'],
                'on the way' => ['cls'=>'s-otw','ico'=>'fa-truck'],
                'on hold'    => ['cls'=>'s-hol','ico'=>'fa-pause'],
                'completed'  => ['cls'=>'s-com','ico'=>'fa-check-circle'],
                'cancelled'  => ['cls'=>'s-can','ico'=>'fa-times-circle'],
            ];
            $si     = $sm[strtolower($order->status)] ?? ['cls'=>'s-pen','ico'=>'fa-circle'];
            $pCls   = $order->payment_status=='paid' ? 'p-paid' : ($order->payment_status=='unpaid' ? 'p-unpaid' : 'p-pending');
            $isFree = $order->payment_method === 'free';
        @endphp

        <div class="info-grid">
            <div class="info-card">
                <h6><i class="fa fa-user-graduate"></i> Student</h6>
                <div class="info-row"><span class="lbl">Name</span><span class="val">{{ $order->user->name ?? 'Guest' }}</span></div>
                <div class="info-row"><span class="lbl">Phone</span><span class="val mono">{{ $order->user->phone ?? '—' }}</span></div>
                <div class="info-row"><span class="lbl">Email</span><span class="val">{{ $order->user->email ?? '—' }}</span></div>
                <div class="info-row"><span class="lbl">Address</span><span class="val" style="text-align:right;">{{ $order->address ?? '—' }}</span></div>
            </div>

            <div class="info-card">
                <h6><i class="fa fa-receipt"></i> Order Info</h6>
                <div class="info-row"><span class="lbl">Order Date</span><span class="val">{{ $order->created_at?->format('d M Y, h:i A') ?? '—' }}</span></div>
                <div class="info-row"><span class="lbl">Payment Method</span><span class="val">{{ ucfirst($order->payment_method) }}</span></div>
                <div class="info-row"><span class="lbl">Payment Status</span><span class="pbadge {{ $pCls }}">{{ ucfirst($order->payment_status) }}</span></div>
                <div class="info-row"><span class="lbl">Order Status</span><span class="sbadge {{ $si['cls'] }}"><i class="fa {{ $si['ico'] }}"></i> {{ ucfirst($order->status) }}</span></div>
            </div>
        </div>

        <div class="section-label"><i class="fa fa-book"></i> Course(s)</div>

        <div class="tw">
            <table class="ct">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td class="c-course-name">{{ $item->product->name ?? 'N/A' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="c-price">
                            @if($isFree)
                                <span class="free-badge"><i class="fa fa-gift me-1"></i>Free</span>
                            @else
                                {{ currency() }}{{ number_format($item->price, 2) }}
                            @endif
                        </td>
                        <td class="c-subtotal">
                            @if($isFree)
                                <span class="free-badge"><i class="fa fa-gift me-1"></i>Free</span>
                            @else
                                {{ currency() }}{{ number_format($item->price * $item->quantity, 2) }}
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="total-box">
            <div class="total-inner">
                <div class="total-row">
                    <span>Total</span>
                    <span class="amount">{{ $order->total > 0 ? currency() . number_format($order->total, 2) : 'Free' }}</span>
                </div>
            </div>
        </div>

    </div>

</div>
</div>
@endsection