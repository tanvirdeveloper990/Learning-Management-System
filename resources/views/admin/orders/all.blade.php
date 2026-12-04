@extends('admin.layouts.app')
@section('title', 'All Orders')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap');
:root {
    --p1:#5b21b6; --p2:#7c3aed; --p3:#ede9fe; --p4:#4c1d95;
    --ink:#0f0e17; --muted:#6b6b8a; --border:#e4e1f5; --surface:#f4f2ff;
}
*{ font-family:'Sora',sans-serif; }
.mono{ font-family:'JetBrains Mono',monospace; }
.pg{ background:var(--surface); min-height:100vh; padding:28px 16px; }
.oc{ background:#fff; border:1px solid var(--border); border-radius:20px; overflow:hidden; box-shadow:0 4px 32px rgba(91,33,182,.07); }
.oh{ background:linear-gradient(120deg,#2d1b69 0%,#5b21b6 55%,#7c3aed 100%); padding:22px 28px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; position:relative; overflow:hidden; }
.oh::after{ content:''; position:absolute; right:-40px; top:-40px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,.05); }
.oh-title{ color:#fff; font-size:18px; font-weight:700; margin:0; display:flex; align-items:center; gap:10px; }
.oh-icon{ width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:15px;color:#fff; }
.btn-new{ background:#fff;color:var(--p1);border:none;border-radius:10px;padding:9px 18px;font-weight:700;font-size:13px;text-decoration:none;display:flex;align-items:center;gap:6px;box-shadow:0 2px 10px rgba(0,0,0,.12);transition:all .15s;position:relative;z-index:1; }
.btn-new:hover{ transform:translateY(-1px); color:var(--p1); }
.stats{ display:flex; border-bottom:1px solid var(--border); background:#faf8ff; flex-wrap:wrap; }
.stat{ flex:1;min-width:100px;padding:14px 20px;border-right:1px solid var(--border); }
.stat:last-child{ border-right:none; }
.stat-n{ font-size:22px;font-weight:700;font-family:'JetBrains Mono',monospace; }
.stat-l{ font-size:10.5px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-top:2px; }

/* ── Filter panel ── */
.fp{ background:#fff; border-bottom:1px solid var(--border); padding:18px 28px; }
.fp-toggle{ display:flex; align-items:center; justify-content:space-between; cursor:pointer; user-select:none; }
.fp-toggle-left{ display:flex; align-items:center; gap:8px; font-size:13px; font-weight:700; color:var(--p4); }
.fp-count{ background:var(--p3); color:var(--p1); font-size:10.5px; font-weight:700; padding:2px 9px; border-radius:20px; }
.fp-chevron{ color:var(--muted); font-size:12px; transition:transform .2s; }
.fp-body{ margin-top:16px; }
.fp-label{ display:block; font-size:10.5px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.4px; margin-bottom:6px; }
.fp-input{ width:100%; border:1.5px solid var(--border); border-radius:9px; padding:9px 12px; font-size:13px; outline:none; transition:.15s; background:#faf8ff; }
.fp-input:focus{ border-color:var(--p2); background:#fff; box-shadow:0 0 0 3px rgba(124,58,237,.1); }
.fp-btn-apply{ background:var(--p1); color:#fff; border:none; border-radius:9px; padding:9px 20px; font-size:13px; font-weight:700; cursor:pointer; }
.fp-btn-reset{ background:#f3f4f6; color:var(--ink); border:1.5px solid var(--border); border-radius:9px; padding:9px 20px; font-size:13px; font-weight:700; text-decoration:none; }
.fp-chip{ display:inline-flex; align-items:center; gap:6px; background:var(--p3); color:var(--p1); font-size:11.5px; font-weight:700; padding:4px 10px 4px 12px; border-radius:20px; margin:4px 6px 0 0; }
.fp-chip a{ color:var(--p1); text-decoration:none; font-weight:800; }

.tw{ overflow-x:auto; }
table.ot{ width:100%;border-collapse:separate;border-spacing:0; }
table.ot thead th{ background:#f3f0fc;color:var(--p4);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;padding:13px 16px;border-bottom:2px solid var(--border);white-space:nowrap; }
table.ot tbody tr{ transition:background .12s; }
table.ot tbody tr:hover{ background:#faf7ff; }
table.ot tbody td{ padding:15px 16px;vertical-align:top;border-bottom:1px solid #f0edf9; }
.c-id{ font-family:'JetBrains Mono',monospace;font-size:13px;font-weight:700;color:var(--p2); }
.c-date{ font-size:11px;color:var(--muted);margin-top:4px; }
.c-name{ font-size:13.5px;font-weight:700;color:var(--ink); }
.c-sub{ font-size:12px;color:var(--muted);margin-top:3px; }
.ar{ display:flex;justify-content:space-between;gap:8px;font-size:12.5px;padding:3px 0; }
.al{ color:var(--muted);font-size:11px;font-weight:700;text-transform:uppercase; }
.av{ font-family:'JetBrains Mono',monospace;font-size:12px;font-weight:700; }
.av.g{ color:#059669; } .av.r{ color:#dc2626; } .av.d{ color:var(--ink); }
.sbadge{ display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:20px;font-size:11.5px;font-weight:700;white-space:nowrap; }
.s-pen{ background:#fef9c3;color:#854d0e; }
.s-pro{ background:#dbeafe;color:#1d4ed8; }
.s-otw{ background:#ccfbf1;color:#0f766e; }
.s-hol{ background:#ffedd5;color:#9a3412; }
.s-cou{ background:#ede9fe;color:#5b21b6; }
.s-com{ background:#dcfce7;color:#15803d; }
.s-can{ background:#fee2e2;color:#991b1b; }
.s-sf{ background:#e0f2fe;color:#075985; }
.ppill{ display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:700;margin-top:6px; }
.ppill.paid{ background:#dcfce7;color:#15803d; }
.ppill.unpaid{ background:#fee2e2;color:#991b1b; }
.meth-badge{ display:inline-block;padding:3px 9px;border-radius:6px;font-size:11px;font-weight:700;background:var(--p3);color:var(--p1);margin-top:6px; }

/* ── Steadfast-only courier button ── */
.cc-steadfast {
    display:inline-flex; align-items:center; gap:6px; padding:6px 13px; border-radius:8px;
    font-size:11.5px; font-weight:700; text-decoration:none; transition:all .15s;
    background:#e0f2fe; color:#075985; border:1px solid #bae6fd;
}
.cc-steadfast:hover{ background:#075985; color:#fff; transform:translateY(-1px); box-shadow:0 4px 10px rgba(7,89,133,.25); }
.cc-sent {
    display:inline-flex; align-items:center; gap:6px; padding:6px 13px; border-radius:8px;
    font-size:11.5px; font-weight:700; background:#dcfce7; color:#15803d;
}

.ag{ display:flex;gap:6px;justify-content:center; }
.abtn{ width:34px;height:34px;border-radius:9px;border:none;display:inline-flex;align-items:center;justify-content:center;font-size:13px;text-decoration:none;transition:all .15s;cursor:pointer; }
.abtn.view{ background:#ede9fe;color:var(--p2); }
.abtn.edit{ background:#dcfce7;color:#15803d; }
.abtn.view:hover{ background:var(--p2);color:#fff;transform:translateY(-2px);box-shadow:0 4px 12px rgba(124,58,237,.3); }
.abtn.edit:hover{ background:#15803d;color:#fff;transform:translateY(-2px);box-shadow:0 4px 12px rgba(21,128,61,.25); }
.empty{ text-align:center;padding:60px 20px; }
.empty-ico{ width:72px;height:72px;border-radius:20px;background:var(--p3);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:28px;color:#a78bfa; }
.pagination .page-link{ color:var(--p2);border-color:var(--border);border-radius:8px;margin:0 2px;font-size:13px; }
.pagination .page-item.active .page-link{ background:linear-gradient(135deg,var(--p2),var(--p4));border-color:var(--p2);color:#fff; }
.pagination .page-link:hover{ background:var(--p3);color:var(--p4); }
@media(max-width:768px){ .stats .stat{ min-width:50%; } table.ot thead th, table.ot tbody td{ padding:10px 12px; } }
</style>

<div class="pg">
<div class="oc">

    <div class="oh">
        <h5 class="oh-title">
            <span class="oh-icon"><i class="fa fa-shopping-bag"></i></span>
            All Orders
        </h5>
        <a href="{{ route('admin.orders-create') }}" class="btn-new">
            <i class="fa fa-plus"></i> New Order
        </a>
    </div>

    <div class="stats">
        <div class="stat"><div class="stat-n" style="color:var(--p1);">{{ $summary['total'] }}</div><div class="stat-l">Total Orders</div></div>
        <div class="stat"><div class="stat-n" style="color:#d97706;">{{ $summary['pending'] }}</div><div class="stat-l">Pending</div></div>
        <div class="stat"><div class="stat-n" style="color:#059669;">{{ $summary['completed'] }}</div><div class="stat-l">Completed</div></div>
        <div class="stat"><div class="stat-n" style="color:#dc2626;">{{ $summary['cancelled'] }}</div><div class="stat-l">Cancelled</div></div>
        <div class="stat"><div class="stat-n" style="color:var(--p2);">{{ currency() }}{{ number_format($summary['revenue'],0) }}</div><div class="stat-l">Revenue</div></div>
    </div>

    {{-- ══════════ Filter Panel ══════════ --}}
    @php
        $activeFilters = collect($request?->only(['keyword','status','payment_status','payment_method','start_date','end_date']) ?? request()->only(['keyword','status','payment_status','payment_method','start_date','end_date']))->filter();
    @endphp
    <div class="fp">
        <div class="fp-toggle" data-bs-toggle="collapse" data-bs-target="#filterBody">
            <div class="fp-toggle-left">
                <i class="fa fa-sliders"></i> Filter & Search
                @if($activeFilters->count() > 0)
                    <span class="fp-count">{{ $activeFilters->count() }} active</span>
                @endif
            </div>
            <i class="fa fa-chevron-down fp-chevron"></i>
        </div>

        <div class="collapse {{ $activeFilters->count() > 0 ? 'show' : '' }}" id="filterBody">
            <form method="GET" class="fp-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="fp-label">Search</label>
                        <input type="text" name="keyword" value="{{ request('keyword') }}" class="fp-input" placeholder="Order ID, name, phone...">
                    </div>
                    <div class="col-md-2">
                        <label class="fp-label">Status</label>
                        <select name="status" class="fp-input">
                            <option value="">All</option>
                            @foreach(['pending','processing','on the way','on hold','steadfast','completed','cancelled'] as $st)
                            <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="fp-label">Payment</label>
                        <select name="payment_status" class="fp-input">
                            <option value="">All</option>
                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="fp-label">Method</label>
                        <select name="payment_method" class="fp-input">
                            <option value="">All</option>
                            <option value="cod" {{ request('payment_method') == 'cod' ? 'selected' : '' }}>COD</option>
                            <option value="sslcommerz" {{ request('payment_method') == 'sslcommerz' ? 'selected' : '' }}>SSL Commerz</option>
                           
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="fp-label">Sort By</label>
                        <select name="sort" class="fp-input">
                            <option value="newest" {{ request('sort','newest') == 'newest' ? 'selected' : '' }}>Newest First</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                            <option value="amount_high" {{ request('sort') == 'amount_high' ? 'selected' : '' }}>Amount: High → Low</option>
                            <option value="amount_low" {{ request('sort') == 'amount_low' ? 'selected' : '' }}>Amount: Low → High</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="fp-label">Start Date</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="fp-input">
                    </div>
                    <div class="col-md-3">
                        <label class="fp-label">End Date</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="fp-input">
                    </div>

                    <div class="col-md-6 d-flex align-items-end justify-content-end gap-2">
                        <a href="{{ route('admin.all-orders') }}" class="fp-btn-reset"><i class="fa fa-rotate-left me-1"></i>Reset</a>
                        <button type="submit" class="fp-btn-apply"><i class="fa fa-search me-1"></i> Apply Filter</button>
                    </div>
                </div>
            </form>

            @if($activeFilters->count() > 0)
            <div class="mt-3">
                @foreach($activeFilters as $key => $val)
                    <span class="fp-chip">
                        {{ str_replace('_',' ',$key) }}: {{ $val }}
                        <a href="{{ request()->fullUrlWithQuery([$key => null]) }}">&times;</a>
                    </span>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <div class="tw">
    <table class="ot">
        <thead>
            <tr>
                <th>#</th>
                <th>Order</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Courier</th>
                <th style="text-align:center;">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
        @php
            $sm = [
                'pending'    => ['cls'=>'s-pen','ico'=>'fa-clock'],
                'processing' => ['cls'=>'s-pro','ico'=>'fa-spinner'],
                'on the way' => ['cls'=>'s-otw','ico'=>'fa-truck'],
                'on hold'    => ['cls'=>'s-hol','ico'=>'fa-pause'],
                'steadfast'  => ['cls'=>'s-sf','ico'=>'fa-box'],
                'completed'  => ['cls'=>'s-com','ico'=>'fa-check-circle'],
                'cancelled'  => ['cls'=>'s-can','ico'=>'fa-times-circle'],
            ];
            $si     = $sm[strtolower($order->status)] ?? ['cls'=>'s-pen','ico'=>'fa-circle'];
            $due    = $order->total - ($order->paid ?? 0);
            $isPaid = strtolower($order->payment_status ?? '') === 'paid';
        @endphp
        <tr>
            <td style="color:var(--muted);font-size:12px;font-weight:600;">{{ $loop->iteration + ($orders->currentPage()-1) * $orders->perPage() }}</td>

           <td style="min-width:155px;">
                <div class="c-id">#{{ str_pad($order->order_id,5,'0',STR_PAD_LEFT) }}</div>
                <div class="c-date"><i class="fa fa-calendar-alt me-1" style="color:#c4b5fd;"></i>{{ $order->created_at?->format('d M Y') ?? '—' }}</div>
                <div class="c-date"><i class="fa fa-clock me-1" style="color:#c4b5fd;"></i>{{ $order->created_at?->format('h:i A') ?? '—' }}</div>
                @php $shops = $order->orderItems->map(fn($i)=>$i->product->vendor->shop_name??null)->filter()->unique()->values(); @endphp
                @foreach($shops as $shop)
                    <span style="display:inline-block;margin-top:5px;background:#ede9fe;color:#6d28d9;font-size:10px;font-weight:700;padding:2px 8px;border-radius:6px;"><i class="fa fa-store me-1"></i>{{ $shop }}</span>
                @endforeach
            </td>

            <td style="min-width:160px;">
                <div class="c-name">{{ $order->user->name ?? 'Guest' }}</div>
                <div class="c-sub mono"><i class="fa fa-phone me-1" style="color:#c4b5fd;font-size:10px;"></i>{{ $order->user->phone ? \Illuminate\Support\Str::limit($order->user->phone, 11, '') : '—' }}</div>
            </td>

            <td style="min-width:155px;">
                <div class="ar"><span class="al">Total</span><span class="av d">{{ currency() }}{{ number_format($order->total,2) }}</span></div>
                <div class="ar"><span class="al">Paid</span><span class="av g">{{ currency() }}{{ number_format($order->paid??0,2) }}</span></div>
                @if($due > 0)<div class="ar"><span class="al">Due</span><span class="av r">{{ currency() }}{{ number_format($due,2) }}</span></div>@endif
                @if($order->payment_method)<span class="meth-badge"><i class="fa fa-credit-card me-1"></i>{{ ucfirst($order->payment_method) }}</span>@endif
            </td>

            <td style="min-width:140px;">
                <span class="sbadge {{ $si['cls'] }}">
                    <i class="fa {{ $si['ico'] }}" style="font-size:10px;"></i>
                    {{ ucfirst($order->status) }}
                </span>
            </td>

            {{-- ✅ শুধু SteadFast — Pathao ও RedX বাদ দেওয়া হয়েছে --}}
            <td style="min-width:130px;">
                @if(strtolower($order->status) === 'steadfast' || !empty($order->steadfast_tracking))
                    <span class="cc-sent" title="Tracking: {{ $order->steadfast_tracking ?? '—' }}">
                        <i class="fa fa-check"></i> Sent
                    </span>
                @else
                    <a href="{{ route('admin.orders.send.steadfast', $order->id) }}"
                        onclick="return confirm('Send this order to SteadFast?')"
                        class="cc-steadfast">
                        <i class="fa fa-box"></i> SteadFast
                    </a>
                @endif
            </td>

            <td style="text-align:center;">
                <div class="ag">
                    <a href="{{ route('admin.orders.show', $order->id) }}" class="abtn view" title="View"><i class="fa fa-eye"></i></a>
                    <a href="{{ route('admin.orders.edit', $order->id) }}" class="abtn edit" title="Edit"><i class="fa fa-pen"></i></a>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="7"><div class="empty"><div class="empty-ico"><i class="fa fa-shopping-bag"></i></div><p style="color:var(--muted);font-size:14px;margin:0;">No orders found for this filter.</p></div></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>

    @if(method_exists($orders,'hasPages') && $orders->hasPages())
    <div style="display:flex;justify-content:space-between;align-items:center;padding:18px 28px;border-top:1px solid var(--border);background:#faf8ff;flex-wrap:wrap;gap:10px;">
        <span style="font-size:12px;color:var(--muted);">
            Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }} orders
        </span>
        {{ $orders->withQueryString()->links() }}
    </div>
    @endif

</div>
</div>
@endsection