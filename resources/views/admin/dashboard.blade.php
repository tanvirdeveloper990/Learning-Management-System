@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<style>
:root {
    --p1: #1B3A6B;
    --p2: #2563eb;
    --border: #e5e7eb;
    --muted: #6b7280;
    --bg: #f3f4f6;
    --green: #059669;
    --amber: #d97706;
    --red: #dc2626;

    --shop-c1: #ea580c; --shop-c2: #f97316; --shop-bg: #fff7ed;
    --ebk-c1:  #0f766e; --ebk-c2:  #14b8a6; --ebk-bg:  #f0fdfa;
    --crs-c1:  #4338ca; --crs-c2:  #6366f1; --crs-bg:  #eef2ff;
}

.dash-page { background: var(--bg); min-height: 100vh; padding: 24px 20px; }

.stat-card { background: #fff; border: 1px solid var(--border); border-radius: 14px; padding: 18px 20px; box-shadow: 0 1px 6px rgba(0,0,0,.05); height: 100%; }
.stat-card.featured { background: linear-gradient(135deg, var(--p1) 0%, #0f2347 100%); color: #fff; border: none; }
.stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
.stat-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--muted); margin-bottom: 3px; }
.stat-val { font-size: 22px; font-weight: 800; color: #111827; line-height: 1.2; }
.stat-card.featured .stat-label { color: rgba(255,255,255,.6); }
.stat-card.featured .stat-val { color: #fff; }
.stat-change { font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 3px; margin-top: 4px; }
.stat-change.up { color: var(--green); } .stat-change.down { color: var(--red); }

.dash-card { background: #fff; border: 1px solid var(--border); border-radius: 14px; overflow: hidden; box-shadow: 0 1px 6px rgba(0,0,0,.05); height: 100%; }
.dash-card-head { padding: 14px 18px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
.dash-card-title { font-size: 13px; font-weight: 700; color: #111827; }
.dash-card-body { padding: 16px 18px; }

.dash-table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
.dash-table th { color: var(--muted); font-weight: 600; font-size: 10.5px; text-transform: uppercase; letter-spacing: .5px; padding: 8px 10px; border-bottom: 1px solid var(--border); text-align: left; }
.dash-table td { padding: 9px 10px; border-bottom: 1px solid #f9fafb; color: #374151; vertical-align: middle; }
.dash-table tr:last-child td { border-bottom: none; }
.dash-table tr:hover td { background: #f9fafb; }
.prod-thumb { width: 30px; height: 30px; object-fit: cover; border-radius: 7px; border: 1px solid var(--border); }

.stock-badge { font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 20px; display: inline-block; }
.stock-badge.low { background: #fef3c7; color: #92400e; }
.stock-badge.out { background: #fee2e2; color: #991b1b; }
.due-val { color: var(--red); font-weight: 700; font-size: 12px; }

/* ── Module header (Shop / Ebook / Course) ── */
.module-card { border-radius: 16px; overflow: hidden; border: 1px solid var(--border); height: 100%; background: #fff; box-shadow: 0 1px 6px rgba(0,0,0,.05); }
.module-head { padding: 18px 20px; color: #fff; position: relative; overflow: hidden; }
.module-head::after { content: ""; position: absolute; right: -30px; top: -30px; width: 130px; height: 130px; border-radius: 50%; background: rgba(255,255,255,.08); }
.module-head.shop   { background: linear-gradient(120deg, var(--shop-c1), var(--shop-c2)); }
.module-head.ebook  { background: linear-gradient(120deg, var(--ebk-c1), var(--ebk-c2)); }
.module-head.course { background: linear-gradient(120deg, var(--crs-c1), var(--crs-c2)); }
.module-icon { width: 38px; height: 38px; border-radius: 10px; background: rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; font-size: 16px; margin-bottom: 8px; }
.module-title { font-size: 15px; font-weight: 800; margin: 0; }
.module-sub { font-size: 11px; opacity: .85; margin: 0; }
.module-body { padding: 16px 20px; }
.module-mini-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 14px; }
.mmini { text-align: center; padding: 8px 4px; border-radius: 10px; background: #f9fafb; }
.mmini .n { font-size: 16px; font-weight: 800; color: #111827; }
.mmini .l { font-size: 9.5px; color: var(--muted); font-weight: 700; text-transform: uppercase; }
.module-link { font-size: 11.5px; font-weight: 700; text-decoration: none; }
.module-link.shop { color: var(--shop-c1); } .module-link.ebook { color: var(--ebk-c1); } .module-link.course { color: var(--crs-c1); }

.legend-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; flex-shrink: 0; }
.legend-row { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; font-size: 12px; }
.legend-name { color: #374151; flex: 1; }
.legend-pct { font-weight: 700; color: #111827; font-size: 12px; }

.section-label { font-size: 13px; font-weight: 800; color: #111827; margin: 26px 0 12px; display: flex; align-items: center; gap: 8px; }
.section-label i { color: var(--p2); }
</style>

<div class="dash-page">

    {{-- ══════════ GLOBAL OVERVIEW ══════════ --}}
    <div class="row g-3 mb-2">

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card featured">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="stat-icon" style="background:rgba(255,255,255,.15);"><i class="fas fa-chart-line text-white"></i></div>
                    <div>
                        <div class="stat-label">Today's Sales</div>
                        <div class="stat-val">{{ currency() }}{{ number_format($todaySales, 2) }}</div>
                    </div>
                </div>
                <div style="border-top:1px solid rgba(255,255,255,.15); padding-top:10px; font-size:12px;">
                    <div class="d-flex justify-content-between mb-1"><span style="color:rgba(255,255,255,.6);">Cash on Delivery</span><span style="color:#fff; font-weight:700;">{{ currency() }}{{ number_format($todayCod, 0) }}</span></div>
                    <div class="d-flex justify-content-between mb-1"><span style="color:rgba(255,255,255,.6);">bKash / Nagad</span><span style="color:#fff; font-weight:700;">{{ currency() }}{{ number_format($todayMfs, 0) }}</span></div>
                    <div class="d-flex justify-content-between mt-2 pt-2" style="border-top:1px solid rgba(255,255,255,.12);">
                        <span style="color:rgba(255,255,255,.6);">vs Yesterday</span>
                        <span class="stat-change" style="color:{{ $salesChange >= 0 ? '#34d399' : '#f87171' }};"><i class="fas fa-arrow-{{ $salesChange >= 0 ? 'up' : 'down' }}"></i> {{ abs($salesChange) }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="stat-icon" style="background:#eff6ff;"><i class="fas fa-coins" style="color:var(--p2);"></i></div>
                    <div><div class="stat-label">Total Revenue (Paid)</div><div class="stat-val">{{ currency() }}{{ number_format($totalRevenue, 2) }}</div></div>
                </div>
                <div style="font-size:11px; color:var(--muted);">Across Shop, Ebook & Course</div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="stat-icon" style="background:#fee2e2;"><i class="fas fa-file-invoice-dollar" style="color:var(--red);"></i></div>
                    <div><div class="stat-label">Total Due Amount</div><div class="stat-val" style="color:var(--red);">{{ currency() }}{{ number_format($totalDue, 2) }}</div></div>
                </div>
                <div style="font-size:11px; color:var(--muted);">Unpaid orders (all types)</div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="stat-icon" style="background:#f0fdf4;"><i class="fas fa-users" style="color:var(--green);"></i></div>
                    <div><div class="stat-label">Total Customers</div><div class="stat-val">{{ $customers }}</div></div>
                </div>
                <div class="d-flex justify-content-between" style="font-size:11px; color:var(--muted);">
                    <span>New (7 days)</span><span class="stat-change up"><i class="fas fa-arrow-up"></i> {{ $new_customers }}</span>
                </div>
            </div>
        </div>

    </div>

    {{-- ══════════ SHOP / EBOOK / COURSE MODULE CARDS ══════════ --}}
    <div class="section-label"><i class="fas fa-th-large"></i> Business Modules Overview</div>

    <div class="row g-3">

        {{-- SHOP --}}
        <div class="col-lg-4">
            <div class="module-card">
                <div class="module-head shop">
                    <div class="module-icon"><i class="fas fa-store"></i></div>
                    <h6 class="module-title">Shop</h6>
                    <p class="module-sub">Physical products & variants</p>
                </div>
                <div class="module-body">
                    <div class="module-mini-stats">
                        <div class="mmini"><div class="n">{{ $modules['shop']['products_count'] }}</div><div class="l">Products</div></div>
                        <div class="mmini"><div class="n">{{ $modules['shop']['orders_count'] }}</div><div class="l">Orders</div></div>
                        <div class="mmini"><div class="n">{{ $modules['shop']['pending'] }}</div><div class="l">Pending</div></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span style="font-size:11px; color:var(--muted); font-weight:700;">REVENUE (PAID)</span>
                        <span style="font-size:15px; font-weight:800; color:var(--shop-c1);">{{ currency() }}{{ number_format($modules['shop']['revenue'], 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span style="font-size:11px; color:var(--muted);">Today's Sale</span>
                        <span style="font-size:12px; font-weight:700; color:#111827;">{{ currency() }}{{ number_format($modules['shop']['today_sale'], 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.products.index') }}" class="module-link shop">Manage Products →</a>
                        <a href="{{ route('admin.all-orders') }}" class="module-link shop">View Orders →</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- EBOOK --}}
        <div class="col-lg-4">
            <div class="module-card">
                <div class="module-head ebook">
                    <div class="module-icon"><i class="fas fa-book"></i></div>
                    <h6 class="module-title">Ebook</h6>
                    <p class="module-sub">Digital books & downloads</p>
                </div>
                <div class="module-body">
                    <div class="module-mini-stats">
                        <div class="mmini"><div class="n">{{ $modules['ebook']['products_count'] }}</div><div class="l">Ebooks</div></div>
                        <div class="mmini"><div class="n">{{ $modules['ebook']['orders_count'] }}</div><div class="l">Orders</div></div>
                        <div class="mmini"><div class="n">{{ $paidEbooks }}/{{ $freeEbooks }}</div><div class="l">Paid/Free</div></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span style="font-size:11px; color:var(--muted); font-weight:700;">REVENUE (PAID)</span>
                        <span style="font-size:15px; font-weight:800; color:var(--ebk-c1);">{{ currency() }}{{ number_format($modules['ebook']['revenue'], 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span style="font-size:11px; color:var(--muted);">Today's Sale</span>
                        <span style="font-size:12px; font-weight:700; color:#111827;">{{ currency() }}{{ number_format($modules['ebook']['today_sale'], 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.ebook-products.index') }}" class="module-link ebook">Manage Ebooks →</a>
                        <a href="{{ route('admin.ebook-orders.index') }}" class="module-link ebook">View Orders →</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- COURSE --}}
        <div class="col-lg-4">
            <div class="module-card">
                <div class="module-head course">
                    <div class="module-icon"><i class="fas fa-graduation-cap"></i></div>
                    <h6 class="module-title">Course</h6>
                    <p class="module-sub">Lessons, quizzes & students</p>
                </div>
                <div class="module-body">
                    <div class="module-mini-stats">
                        <div class="mmini"><div class="n">{{ $modules['course']['products_count'] }}</div><div class="l">Courses</div></div>
                        <div class="mmini"><div class="n">{{ $enrolledStudents }}</div><div class="l">Students</div></div>
                        <div class="mmini"><div class="n">{{ $totalLessons }}/{{ $totalQuizzes }}</div><div class="l">Lsn/Quiz</div></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span style="font-size:11px; color:var(--muted); font-weight:700;">REVENUE (PAID)</span>
                        <span style="font-size:15px; font-weight:800; color:var(--crs-c1);">{{ currency() }}{{ number_format($modules['course']['revenue'], 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span style="font-size:11px; color:var(--muted);">Today's Sale</span>
                        <span style="font-size:12px; font-weight:700; color:#111827;">{{ currency() }}{{ number_format($modules['course']['today_sale'], 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.courses.index') }}" class="module-link course">Manage Courses →</a>
                        <a href="{{ route('admin.course-orders.index') }}" class="module-link course">View Orders →</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ══════════ REVENUE TREND (Shop vs Ebook vs Course) ══════════ --}}
    <div class="section-label"><i class="fas fa-chart-area"></i> Revenue Trend (Last 30 Days)</div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="dash-card">
                <div class="dash-card-head">
                    <span class="dash-card-title">Shop vs Ebook vs Course</span>
                    <div class="d-flex gap-3" style="font-size:11px;">
                        <span><span class="legend-dot" style="background:var(--shop-c1);"></span> Shop</span>
                        <span><span class="legend-dot" style="background:var(--ebk-c1);"></span> Ebook</span>
                        <span><span class="legend-dot" style="background:var(--crs-c1);"></span> Course</span>
                    </div>
                </div>
                <div class="dash-card-body">
                    <canvas id="revenueTrendChart" style="max-height:260px;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dash-card">
                <div class="dash-card-head"><span class="dash-card-title">Revenue Share</span></div>
                <div class="dash-card-body">
                    <div class="d-flex justify-content-center mb-3">
                        <div style="position:relative; width:150px; height:150px;">
                            <canvas id="revenueShareDonut"></canvas>
                        </div>
                    </div>
                    <div class="legend-row"><span class="legend-dot" style="background:var(--shop-c1);"></span><span class="legend-name">Shop</span><span class="legend-pct">{{ currency() }}{{ number_format($modules['shop']['revenue'], 0) }}</span></div>
                    <div class="legend-row"><span class="legend-dot" style="background:var(--ebk-c1);"></span><span class="legend-name">Ebook</span><span class="legend-pct">{{ currency() }}{{ number_format($modules['ebook']['revenue'], 0) }}</span></div>
                    <div class="legend-row"><span class="legend-dot" style="background:var(--crs-c1);"></span><span class="legend-name">Course</span><span class="legend-pct">{{ currency() }}{{ number_format($modules['course']['revenue'], 0) }}</span></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════ TOP SELLING (per module) ══════════ --}}
    <div class="section-label"><i class="fas fa-fire"></i> Top Selling Items</div>

    <div class="row g-3">

        @foreach ([['shop','Shop Products','shop-c1'],['ebook','Top Ebooks','ebk-c1'],['course','Top Courses','crs-c1']] as [$type, $label, $colorVar])
        <div class="col-lg-4">
            <div class="dash-card">
                <div class="dash-card-head"><span class="dash-card-title">{{ $label }}</span></div>
                <table class="dash-table">
                    <thead><tr><th style="padding-left:18px;">Name</th><th>Sold</th><th>Sales</th></tr></thead>
                    <tbody>
                        @forelse ($modules[$type]['top_selling'] as $row)
                        <tr>
                            <td style="padding-left:18px;">
                                <div class="d-flex align-items-center gap-2">
                                    @if($row->product?->featured_image_1)
                                        <img src="{{ Storage::url($row->product->featured_image_1) }}" class="prod-thumb">
                                    @endif
                                    <span class="fw-semibold" style="max-width:110px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $row->product?->name ?? '—' }}</span>
                                </div>
                            </td>
                            <td class="fw-bold">{{ $row->sold_qty }}</td>
                            <td style="color:var(--{{ $colorVar }}); font-weight:700;">{{ currency() }}{{ number_format($row->sales_amount, 0) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">No sales yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endforeach

    </div>

    {{-- ══════════ SHOP STOCK + TOP CUSTOMERS ══════════ --}}
    <div class="row g-3 mt-1">

        <div class="col-lg-4">
            <div class="dash-card">
                <div class="dash-card-head">
                    <span class="dash-card-title">Shop Stock Summary</span>
                </div>
                <div class="dash-card-body">
                    <div class="d-flex justify-content-center mb-3">
                        <div style="position:relative; width:150px; height:150px;">
                            <canvas id="stockDonut"></canvas>
                            <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); text-align:center;">
                                <div style="font-size:20px; font-weight:800; color:#111827;">{{ $shopStockTotal }}</div>
                                <div style="font-size:9px; color:var(--muted);">Products</div>
                            </div>
                        </div>
                    </div>
                    <div class="legend-row"><span class="legend-dot" style="background:#3b82f6;"></span><span class="legend-name">In Stock (Good)</span><span class="legend-pct">{{ $goodStock }}</span></div>
                    <div class="legend-row"><span class="legend-dot" style="background:#f59e0b;"></span><span class="legend-name">Low Stock</span><span class="legend-pct">{{ $lowStock }}</span></div>
                    <div class="legend-row"><span class="legend-dot" style="background:#ef4444;"></span><span class="legend-name">Out of Stock</span><span class="legend-pct">{{ $outOfStock }}</span></div>
                    <div class="legend-row"><span class="legend-dot" style="background:#10b981;"></span><span class="legend-name">Over Stock</span><span class="legend-pct">{{ $overStock }}</span></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dash-card">
                <div class="dash-card-head"><span class="dash-card-title">Low Stock Alerts</span></div>
                <div class="dash-card-body p-0">
                    @forelse($lowStockProducts as $sp)
                    <div style="padding:12px 18px; border-bottom:1px solid #f9fafb; display:flex; align-items:center; gap:12px;">
                        @if($sp->featured_image_1)
                            <img src="{{ Storage::url($sp->featured_image_1) }}" style="width:36px; height:36px; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
                        @else
                            <div style="width:36px; height:36px; background:#f3f4f6; border-radius:8px; display:flex; align-items:center; justify-content:center;"><i class="fas fa-box" style="color:#d1d5db;"></i></div>
                        @endif
                        <div style="flex:1; min-width:0;">
                            <div style="font-size:12px; font-weight:600; color:#111827; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $sp->name }}</div>
                            <div style="font-size:11px; color:var(--muted);">Stock: {{ $sp->stock }} pcs</div>
                        </div>
                        <span class="stock-badge {{ $sp->stock <= 5 ? 'out' : 'low' }}">Min: 10</span>
                    </div>
                    @empty
                    <div class="text-center py-5 text-muted" style="font-size:13px;">
                        <i class="fas fa-check-circle d-block mb-2" style="font-size:22px; color:#10b981;"></i>
                        All shop products well stocked
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dash-card">
                <div class="dash-card-head">
                    <span class="dash-card-title">Top Customers</span>
                    <a href="{{ route('admin.customers.index') }}" style="font-size:11px; color:var(--p2); text-decoration:none; font-weight:600;">View All</a>
                </div>
                <table class="dash-table">
                    <thead><tr><th style="padding-left:18px;">Customer</th><th>Sales</th><th>Due</th></tr></thead>
                    <tbody>
                        @forelse($topCustomers as $tc)
                        <tr>
                            <td style="padding-left:18px;">
                                <div style="font-size:12px; font-weight:600; color:#111827;">{{ $tc->user?->name ?? 'Guest' }}</div>
                                <div style="font-size:10px; color:var(--muted);">{{ $tc->user?->phone ?? '' }}</div>
                            </td>
                            <td style="font-weight:700; font-size:12px; color:var(--p1);">{{ currency() }}{{ number_format($tc->total_sales, 0) }}</td>
                            <td class="due-val">{{ currency() }}{{ number_format($tc->total_due, 0) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">No data yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const labels = @json($chartLabels);

/* ── Revenue Trend: Shop vs Ebook vs Course ── */
new Chart(document.getElementById('revenueTrendChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [
            { label: 'Shop',   data: @json($chartShop),   borderColor: '#ea580c', backgroundColor: 'rgba(234,88,12,.08)',  borderWidth: 2, pointRadius: 0, tension: .4, fill: true },
            { label: 'Ebook',  data: @json($chartEbook),  borderColor: '#0f766e', backgroundColor: 'rgba(15,118,110,.08)', borderWidth: 2, pointRadius: 0, tension: .4, fill: true },
            { label: 'Course', data: @json($chartCourse), borderColor: '#4338ca', backgroundColor: 'rgba(67,56,202,.08)',  borderWidth: 2, pointRadius: 0, tension: .4, fill: true },
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ' ' + ctx.dataset.label + ': ৳' + Number(ctx.raw).toLocaleString() } } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 }, color: '#9ca3af', maxTicksLimit: 8 } },
            y: { grid: { color: '#f3f4f6' }, ticks: { font: { size: 10 }, color: '#9ca3af', callback: v => v >= 1000 ? (v/1000)+'k' : v } }
        }
    }
});

/* ── Revenue Share Donut ── */
new Chart(document.getElementById('revenueShareDonut').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Shop', 'Ebook', 'Course'],
        datasets: [{
            data: [{{ $modules['shop']['revenue'] }}, {{ $modules['ebook']['revenue'] }}, {{ $modules['course']['revenue'] }}],
            backgroundColor: ['#ea580c', '#0f766e', '#4338ca'],
            borderWidth: 0, hoverOffset: 4,
        }]
    },
    options: { responsive: true, maintainAspectRatio: true, cutout: '70%', plugins: { legend: { display: false } } }
});

/* ── Shop Stock Donut ── */
new Chart(document.getElementById('stockDonut').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['In Stock', 'Low Stock', 'Out of Stock', 'Over Stock'],
        datasets: [{
            data: [{{ $goodStock }}, {{ $lowStock }}, {{ $outOfStock }}, {{ $overStock }}],
            backgroundColor: ['#3b82f6', '#f59e0b', '#ef4444', '#10b981'],
            borderWidth: 0, hoverOffset: 4,
        }]
    },
    options: { responsive: true, maintainAspectRatio: true, cutout: '70%', plugins: { legend: { display: false } } }
});
</script>
@endsection