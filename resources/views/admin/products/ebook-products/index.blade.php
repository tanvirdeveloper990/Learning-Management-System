@extends('admin.layouts.app')

@section('title', 'Ebook Products')

@section('content')
<style>
:root {
    --ebk1: #0f766e; --ebk2: #14b8a6; --ebk3: #f0fdfa;
    --ink: #0f1720; --muted: #6b7280; --border: #e5e7eb;
    --green: #059669; --red: #dc2626; --amber: #d97706;
}

.ebk-page { background: #f3f4f6; min-height: 100vh; padding: 28px 0; }
.ebk-wrap { max-width: 1280px; margin: 0 auto; padding: 0 16px; }

/* Header */
.ebk-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px; }
.ebk-title { font-size: 21px; font-weight: 800; color: var(--ink); display: flex; align-items: center; gap: 10px; }
.ebk-title-icon { width: 38px; height: 38px; border-radius: 11px; background: linear-gradient(135deg, var(--ebk1), var(--ebk2)); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px; }
.ebk-subtitle { font-size: 12.5px; color: var(--muted); margin-top: 3px; }
.ebk-btn-add { background: linear-gradient(135deg, var(--ebk1), var(--ebk2)); color: #fff; border: none; border-radius: 10px; padding: 10px 20px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; box-shadow: 0 4px 12px rgba(15,118,110,.25); transition: all .15s; }
.ebk-btn-add:hover { opacity: .92; color: #fff; transform: translateY(-1px); }

/* KPI cards */
.ebk-kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }
@media (max-width: 900px) { .ebk-kpis { grid-template-columns: repeat(2, 1fr); } }
.ebk-kpi { background: #fff; border: 1px solid var(--border); border-radius: 14px; padding: 16px 18px; display: flex; align-items: center; gap: 13px; box-shadow: 0 1px 6px rgba(0,0,0,.04); }
.ebk-kpi-icon { width: 42px; height: 42px; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #fff; flex-shrink: 0; }
.ebk-kpi-label { font-size: 10.5px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .04em; }
.ebk-kpi-val { font-size: 19px; font-weight: 800; color: var(--ink); }

/* Filter card */
.ebk-filter { background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 18px 20px; margin-bottom: 20px; box-shadow: 0 1px 6px rgba(0,0,0,.04); }
.ebk-flabel { display: block; font-size: 10.5px; font-weight: 700; color: var(--muted); margin-bottom: 5px; text-transform: uppercase; letter-spacing: .03em; }
.ebk-finput { width: 100%; border: 1.5px solid var(--border); border-radius: 9px; padding: 9px 12px; font-size: 13px; outline: none; transition: .15s; background: #fafbfc; }
.ebk-finput:focus { border-color: var(--ebk2); background: #fff; box-shadow: 0 0 0 3px rgba(20,184,166,.12); }
.ebk-fbtn-apply { background: var(--ebk1); color: #fff; border: none; border-radius: 9px; padding: 9px 20px; font-size: 13px; font-weight: 700; cursor: pointer; }
.ebk-fbtn-reset { background: #f3f4f6; color: var(--ink); border: 1.5px solid var(--border); border-radius: 9px; padding: 9px 20px; font-size: 13px; font-weight: 700; text-decoration: none; }

/* Table card */
.ebk-table-card { background: #fff; border: 1px solid var(--border); border-radius: 16px; overflow: hidden; box-shadow: 0 1px 6px rgba(0,0,0,.04); }
.ebk-table-head-row { display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; border-bottom: 1px solid var(--border); }
.ebk-table-head-title { font-size: 13.5px; font-weight: 700; color: var(--ink); }
.ebk-count-badge { background: var(--ebk3); color: var(--ebk1); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 20px; }

table.ebk-table { width: 100%; border-collapse: collapse; }
table.ebk-table thead th { background: #f7fdfc; color: var(--ebk1); font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; padding: 12px 16px; text-align: left; border-bottom: 1px solid var(--border); white-space: nowrap; }
table.ebk-table tbody tr { border-top: 1px solid #f3f4f6; transition: background .1s; }
table.ebk-table tbody tr:hover { background: #f7fdfc; }
table.ebk-table tbody td { padding: 12px 16px; font-size: 13px; color: var(--ink); vertical-align: middle; }

.ebk-cover { width: 42px; height: 52px; border-radius: 6px; object-fit: cover; border: 1px solid var(--border); flex-shrink: 0; }
.ebk-cover-empty { width: 42px; height: 52px; border-radius: 6px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #cbd5e1; font-size: 14px; flex-shrink: 0; }
.ebk-name { font-weight: 700; font-size: 13px; color: var(--ink); }
.ebk-sku { font-size: 11px; color: var(--muted); margin-top: 2px; font-family: 'Courier New', monospace; }

.ebk-badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.ebk-badge.active { background: #dcfce7; color: #15803d; }
.ebk-badge.inactive { background: #fee2e2; color: #991b1b; }
.ebk-badge.free { background: #dbeafe; color: #1d4ed8; }
.ebk-badge.paid { background: var(--ebk3); color: var(--ebk1); }

.ebk-file-pill { display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px; border-radius: 7px; font-size: 10.5px; font-weight: 700; margin-bottom: 3px; white-space: nowrap; }
.ebk-file-pill.yes-full { background: #fee2e2; color: #991b1b; }
.ebk-file-pill.yes-preview { background: #dcfce7; color: #15803d; }
.ebk-file-pill.no { background: #f3f4f6; color: #9ca3af; }

.ebk-price-val { font-weight: 700; color: var(--ebk1); font-family: 'Courier New', monospace; }

.ebk-ag { display: flex; gap: 6px; justify-content: center; }
.ebk-abtn { width: 32px; height: 32px; border-radius: 8px; border: none; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; text-decoration: none; transition: all .15s; cursor: pointer; }
.ebk-abtn.edit { background: var(--ebk3); color: var(--ebk1); }
.ebk-abtn.edit:hover { background: var(--ebk1); color: #fff; transform: translateY(-2px); }
.ebk-abtn.delete { background: #fee2e2; color: #dc2626; }
.ebk-abtn.delete:hover { background: #dc2626; color: #fff; transform: translateY(-2px); }

.ebk-empty { text-align: center; padding: 60px 20px; color: #d1d5db; }
.ebk-empty i { font-size: 40px; margin-bottom: 12px; display: block; }
.ebk-pagination-wrap { padding: 16px 20px; }

/* Mobile cards */
.ebk-mobile-card { border-bottom: 1px solid #f3f4f6; padding: 14px 16px; }
</style>

<div class="ebk-page">
<div class="ebk-wrap">

    {{-- Header --}}
    <div class="ebk-header">
        <div>
            <div class="ebk-title">
                <span class="ebk-title-icon"><i class="fa fa-book"></i></span>
                Ebook Products
            </div>
            <p class="ebk-subtitle">Manage your digital library — full books & preview samples</p>
        </div>
        <a href="{{ route('admin.ebook-products.create') }}" class="ebk-btn-add">
            <i class="fa fa-plus"></i> Add Ebook Product
        </a>
    </div>

    {{-- KPI Cards --}}
    @php
        $totalCount    = $products->total();
        $activeCount   = $products->where('status', 1)->count();
        $freeCount     = $products->where('pricing_type', 'free')->count();
        $paidCount     = $products->where('pricing_type', 'paid')->count();
    @endphp
    <div class="ebk-kpis">
        <div class="ebk-kpi">
            <div class="ebk-kpi-icon" style="background:linear-gradient(135deg,var(--ebk1),var(--ebk2));"><i class="fa fa-book"></i></div>
            <div>
                <div class="ebk-kpi-label">Total Ebooks</div>
                <div class="ebk-kpi-val">{{ $totalCount }}</div>
            </div>
        </div>
        <div class="ebk-kpi">
            <div class="ebk-kpi-icon" style="background:linear-gradient(135deg,#10b981,#059669);"><i class="fa fa-circle-check"></i></div>
            <div>
                <div class="ebk-kpi-label">Active (this page)</div>
                <div class="ebk-kpi-val">{{ $activeCount }}</div>
            </div>
        </div>
        <div class="ebk-kpi">
            <div class="ebk-kpi-icon" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);"><i class="fa fa-gift"></i></div>
            <div>
                <div class="ebk-kpi-label">Free (this page)</div>
                <div class="ebk-kpi-val">{{ $freeCount }}</div>
            </div>
        </div>
        <div class="ebk-kpi">
            <div class="ebk-kpi-icon" style="background:linear-gradient(135deg,#f59e0b,#d97706);"><i class="fa fa-dollar-sign"></i></div>
            <div>
                <div class="ebk-kpi-label">Paid (this page)</div>
                <div class="ebk-kpi-val">{{ $paidCount }}</div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="ebk-filter">
        <form action="{{ route('admin.ebook-products.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="ebk-flabel">Product Name</label>
                    <input type="text" name="name" class="ebk-finput" placeholder="Search by name..." value="{{ request('name') }}">
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="ebk-flabel">Category</label>
                    <select name="category_id" class="ebk-finput">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <label class="ebk-flabel">Start Date</label>
                    <input type="date" name="start_date" class="ebk-finput" value="{{ request('start_date') }}">
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <label class="ebk-flabel">End Date</label>
                    <input type="date" name="end_date" class="ebk-finput" value="{{ request('end_date') }}">
                </div>
                <div class="col-12 col-lg-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="ebk-fbtn-apply flex-fill"><i class="fa fa-search me-1"></i> Filter</button>
                        <a href="{{ route('admin.ebook-products.index') }}" class="ebk-fbtn-reset flex-fill text-center"><i class="fa fa-rotate-left me-1"></i> Reset</a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Table Card --}}
    <div class="ebk-table-card">
        <div class="ebk-table-head-row">
            <span class="ebk-table-head-title">Product List</span>
            <span class="ebk-count-badge">{{ $totalCount }} products</span>
        </div>

        {{-- Desktop Table --}}
        <div class="table-responsive d-none d-lg-block">
            <table class="ebk-table">
                <thead>
                    <tr>
                        <th style="width:44px;">#</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Files</th>
                        <th class="text-end">Price</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td class="text-muted" style="font-size:11.5px; font-weight:600;">
                            {{ $loop->iteration + ($products->currentPage()-1) * $products->perPage() }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($product->featured_image_1)
                                    <img src="{{ Storage::url($product->featured_image_1) }}" class="ebk-cover" alt="">
                                @else
                                    <div class="ebk-cover-empty"><i class="fa fa-book"></i></div>
                                @endif
                                <div>
                                    <div class="ebk-name">{{ $product->name }}</div>
                                    <div class="ebk-sku">{{ $product->sku }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:12px; color:var(--muted);">{{ $product->category->name ?? 'N/A' }}</td>
                        <td style="font-size:12px; color:var(--muted);">{{ $product->brand->name ?? 'N/A' }}</td>
                        <td>
                            <div class="ebk-file-pill {{ $product->ebook_file ? 'yes-full' : 'no' }}">
                                <i class="fa {{ $product->ebook_file ? 'fa-lock' : 'fa-circle-xmark' }}"></i>
                                {{ $product->ebook_file ? 'Full Book' : 'No File' }}
                            </div><br>
                            <div class="ebk-file-pill {{ $product->ebook_preview_file ?? null ? 'yes-preview' : 'no' }}">
                                <i class="fa {{ ($product->ebook_preview_file ?? null) ? 'fa-eye' : 'fa-circle-xmark' }}"></i>
                                {{ ($product->ebook_preview_file ?? null) ? 'Preview' : 'No Preview' }}
                            </div>
                        </td>
                        <td class="text-end">
                            @if($product->pricing_type === 'free')
                                <span class="ebk-badge free"><i class="fa fa-gift"></i> Free</span>
                            @else
                                <div class="ebk-price-val">{{ currency() }}{{ number_format($product->regular_price,2) }}</div>
                                @if($product->sale_price)
                                    <div style="font-size:11px; color:var(--muted); text-decoration:line-through;">{{ currency() }}{{ number_format($product->sale_price,2) }}</div>
                                @endif
                            @endif
                        </td>
                        <td>
                            <span class="ebk-badge {{ $product->status == 1 ? 'active' : 'inactive' }}">
                                <i class="fa {{ $product->status == 1 ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                                {{ $product->status == 1 ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="ebk-ag">
                                <a href="{{ route('admin.ebook-products.edit', $product->id) }}" class="ebk-abtn edit" title="Edit"><i class="fa fa-pen"></i></a>

                                <form id="delete-form-{{ $product->id }}" action="{{ route('admin.ebook-products.destroy', $product->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button type="button" data-id="{{ $product->id }}" class="ebk-abtn delete delete-btn" title="Delete"><i class="fa fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8"><div class="ebk-empty"><i class="fa fa-inbox"></i><p class="mb-0">No ebook products found.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="d-lg-none">
            @forelse($products as $product)
            <div class="ebk-mobile-card">
                <div class="d-flex gap-3">
                    @if($product->featured_image_1)
                        <img src="{{ Storage::url($product->featured_image_1) }}" class="ebk-cover" style="width:52px;height:64px;" alt="">
                    @else
                        <div class="ebk-cover-empty" style="width:52px;height:64px;"><i class="fa fa-book"></i></div>
                    @endif
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="ebk-name">{{ $product->name }}</div>
                            <span class="ebk-badge {{ $product->status == 1 ? 'active' : 'inactive' }}">{{ $product->status == 1 ? 'Active' : 'Inactive' }}</span>
                        </div>
                        <div class="ebk-sku mb-1">{{ $product->sku }}</div>
                        <span class="ebk-badge {{ $product->pricing_type === 'free' ? 'free' : 'paid' }}">
                            {{ $product->pricing_type === 'free' ? 'Free' : currency() . number_format($product->regular_price,2) }}
                        </span>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-2 flex-wrap">
                    <div class="ebk-file-pill {{ $product->ebook_file ? 'yes-full' : 'no' }}">
                        <i class="fa {{ $product->ebook_file ? 'fa-lock' : 'fa-circle-xmark' }}"></i> {{ $product->ebook_file ? 'Full Book' : 'No File' }}
                    </div>
                    <div class="ebk-file-pill {{ ($product->ebook_preview_file ?? null) ? 'yes-preview' : 'no' }}">
                        <i class="fa {{ ($product->ebook_preview_file ?? null) ? 'fa-eye' : 'fa-circle-xmark' }}"></i> {{ ($product->ebook_preview_file ?? null) ? 'Preview' : 'No Preview' }}
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('admin.ebook-products.edit', $product->id) }}" class="btn btn-sm flex-fill" style="background:var(--ebk3); color:var(--ebk1); font-weight:700;">
                        <i class="fa fa-pen me-1"></i> Edit
                    </a>
                    <form id="delete-form-m-{{ $product->id }}" action="{{ route('admin.ebook-products.destroy', $product->id) }}" method="POST" class="flex-fill">
                        @csrf
                        @method('DELETE')
                        <button type="button" data-id="m-{{ $product->id }}" class="btn btn-sm w-100 delete-btn" style="background:#fee2e2; color:#dc2626; font-weight:700;">
                            <i class="fa fa-trash me-1"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="ebk-empty"><i class="fa fa-inbox"></i><p class="mb-0">No ebook products found.</p></div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
        <div class="ebk-pagination-wrap d-flex justify-content-between align-items-center flex-wrap gap-2" style="border-top:1px solid var(--border);">
            <span style="font-size:12px; color:var(--muted);">Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }}</span>
            {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>

</div>
</div>
@endsection

@section('script')
<script>
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            if (confirm('Are you sure you want to delete this ebook product?')) {
                document.getElementById('delete-form-' + id)?.submit();
            }
        });
    });
</script>
@endsection