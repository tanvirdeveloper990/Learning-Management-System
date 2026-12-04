@extends('admin.layouts.app')
@section('title', 'Edit Ebook Order #' . $order->order_id)

@section('content')
<style>
:root{
    --p:#2563eb; --p-dark:#1e40af; --p-light:#dbeafe;
    --ink:#1e1b4b; --muted:#6b7280; --border:#e5e7eb;
    --green:#059669; --red:#dc2626;
}
.co-wrap{ max-width:1180px; margin:0 auto; padding:20px 16px; }
.co-top{ display:flex; justify-content:space-between; align-items:center; margin-bottom:22px; flex-wrap:wrap; gap:10px; }
.co-title{ font-size:19px; font-weight:800; color:var(--ink); display:flex; align-items:center; gap:10px; }
.co-title-icon{ width:34px; height:34px; border-radius:9px; background:var(--p); display:grid; place-items:center; color:#fff; font-size:13px; }
.co-actions{ display:flex; gap:8px; }
.co-btn{ display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; transition:.15s; }
.co-btn-outline{ border:1.5px solid var(--border); background:#fff; color:var(--ink); }
.co-btn-outline:hover{ border-color:var(--p); color:var(--p); }
.co-btn-ghost{ border:1.5px solid var(--p); background:var(--p-light); color:var(--p); }
.co-btn-ghost:hover{ background:var(--p); color:#fff; }
.co-layout{ display:grid; grid-template-columns:1fr 360px; gap:18px; align-items:start; }
@media(max-width:900px){ .co-layout{ grid-template-columns:1fr; } }
.co-card{ background:#fff; border:1px solid var(--border); border-radius:14px; overflow:hidden; margin-bottom:16px; box-shadow:0 1px 8px rgba(0,0,0,.05); }
.co-card-head{ background:linear-gradient(135deg,#eff6ff,var(--p-light)); padding:11px 18px; border-bottom:1px solid #bfdbfe; display:flex; justify-content:space-between; align-items:center; }
.co-card-title{ font-size:12.5px; font-weight:700; color:var(--p-dark); display:flex; align-items:center; gap:7px; }
.co-card-icon{ width:24px; height:24px; border-radius:6px; background:var(--p); display:grid; place-items:center; font-size:10px; color:#fff; }
.co-card-body{ padding:18px; }
.f-label{ display:block; font-size:10.5px; font-weight:700; color:var(--muted); margin-bottom:4px; text-transform:uppercase; letter-spacing:.5px; }
.f-input{ width:100%; border:1.5px solid var(--border); border-radius:8px; padding:9px 12px; font-size:13.5px; color:var(--ink); outline:none; background:#fff; font-family:inherit; transition:.15s; }
.f-input:focus{ border-color:var(--p); box-shadow:0 0 0 3px rgba(37,99,235,.1); }
.f-input[readonly]{ background:#f8f9fa; color:#9ca3af; }
.g2{ display:grid; grid-template-columns:1fr 1fr; gap:12px; }
.g-prod{ display:grid; grid-template-columns:1fr 100px 90px 100px 38px; gap:8px; align-items:end; }
@media(max-width:700px){ .g2{ grid-template-columns:1fr; } .g-prod{ grid-template-columns:1fr 1fr; } }
.prod-row{ background:#f8fafc; border:1px solid #dbeafe; border-radius:10px; padding:14px; margin-bottom:10px; }
.btn-add{ background:var(--p-light); color:var(--p); border:none; border-radius:7px; padding:7px 14px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:5px; transition:.15s; }
.btn-add:hover{ background:var(--p); color:#fff; }
.btn-del{ background:#fee2e2; color:var(--red); border:none; border-radius:7px; width:34px; height:34px; display:grid; place-items:center; cursor:pointer; transition:.15s; }
.btn-del:hover{ background:var(--red); color:#fff; }
.sum-line{ display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid var(--border); font-size:13px; }
.sum-line:last-of-type{ border:none; }
.sum-val{ font-weight:700; font-family:monospace; }
.grand{ background:linear-gradient(135deg,var(--p),var(--p-dark)); margin:10px -18px -18px; padding:14px 18px; display:flex; justify-content:space-between; align-items:center; }
.grand span{ color:#fff; font-weight:700; }
.grand .sum-val{ font-size:16px; }
.btn-submit{ width:100%; background:linear-gradient(135deg,var(--p),var(--p-dark)); color:#fff; border:none; border-radius:9px; padding:12px; font-size:14px; font-weight:700; cursor:pointer; margin-top:12px; display:flex; align-items:center; justify-content:center; gap:7px; box-shadow:0 4px 14px rgba(37,99,235,.35); transition:.15s; }
.btn-submit:hover{ transform:translateY(-1px); }
.no-prod{ text-align:center; padding:24px; color:#93c5fd; font-size:13px; }
.no-prod i{ font-size:26px; display:block; margin-bottom:6px; }
</style>

<div class="co-wrap">

<div class="co-top">
    <div class="co-title">
        <span class="co-title-icon"><i class="fa fa-edit"></i></span>
        Edit Ebook Order
        <span style="font-size:14px;color:var(--muted);font-weight:500;">#{{ $order->order_id }}</span>
    </div>
    <div class="co-actions">
        <a href="{{ route('admin.ebook-orders.show', $order->id) }}" class="co-btn co-btn-ghost"><i class="fa fa-eye"></i> View</a>
        <a href="{{ route('admin.ebook-orders.index') }}" class="co-btn co-btn-outline"><i class="fa fa-arrow-left"></i> Back</a>
    </div>
</div>

<form action="{{ route('admin.ebook-orders.update', $order->id) }}" method="POST" id="orderForm">
@csrf @method('PUT')

<div class="co-layout">

<!-- LEFT -->
<div>

    <!-- Customer -->
    <div class="co-card">
        <div class="co-card-head">
            <div class="co-card-title"><span class="co-card-icon"><i class="fa fa-user"></i></span> Customer Information</div>
        </div>
        <div class="co-card-body">
            <div style="margin-bottom:12px;">
                <label class="f-label">Customer <span style="color:var(--red)">*</span></label>
                <select name="user_id" id="custSel" class="f-input" required>
                    <option value="">-- Choose --</option>
                    @foreach($users as $u)
                    <option value="{{ $u->id }}" data-phone="{{ $u->phone }}" data-address="{{ $u->address }}" {{ $order->user_id == $u->id ? 'selected' : '' }}>
                        {{ $u->name }} — {{ $u->phone }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="g2">
                <div><label class="f-label">Phone</label><input id="cPhone" class="f-input" readonly value="{{ $order->user->phone ?? '' }}"></div>
                <div><label class="f-label">Address</label><input id="cAddr" class="f-input" readonly value="{{ $order->address ?? ($order->user->address ?? '') }}"></div>
            </div>
            <div class="mt-3">
                <label class="f-label">Address <span style="color:var(--red)">*</span></label>
                <input type="text" name="address" class="f-input" value="{{ $order->address }}" required>
            </div>
        </div>
    </div>

    <!-- Products -->
    <div class="co-card">
        <div class="co-card-head">
            <div class="co-card-title"><span class="co-card-icon"><i class="fa fa-book"></i></span> Ebook Items</div>
            <button type="button" class="btn-add" id="addBtn"><i class="fa fa-plus"></i> Add Book</button>
        </div>
        <div class="co-card-body">
            <div id="prodRows">
                @forelse($order->orderItems as $oi)
                <div class="prod-row">
                    <div class="g-prod">
                        <div>
                            <label class="f-label">Ebook</label>
                            <select class="f-input p-sel">
                                <option value="">-- Select --</option>
                                @foreach($products as $p)
                                <option value="{{ $p->id }}" data-price="{{ $p->pricing_type === 'free' ? 0 : $p->sale_price }}" {{ $oi->product_id == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} ({{ $p->pricing_type === 'free' ? 'Free' : currency().number_format($p->sale_price,0) }})
                                </option>
                                @endforeach
                            </select>
                            <input type="hidden" class="p-hid" name="products[]" value="{{ $oi->product_id }}">
                        </div>
                        <div><label class="f-label">Price</label><input type="text" class="f-input p-price" readonly value="{{ number_format($oi->price,0) }}"></div>
                        <div><label class="f-label">Qty</label><input type="number" class="f-input p-qty" min="1" value="{{ $oi->quantity }}"></div>
                        <div><label class="f-label">Subtotal</label><input type="text" class="f-input p-sub" readonly value="{{ number_format($oi->quantity*$oi->price,0) }}" style="color:var(--p);font-weight:700;"></div>
                        <button type="button" class="btn-del p-del" style="margin-top:18px;"><i class="fa fa-trash fa-xs"></i></button>
                    </div>
                </div>
                @empty
                <div class="no-prod" id="noProd"><i class="fa fa-book"></i> No items — click Add Book</div>
                @endforelse
            </div>

            <template id="rowTpl">
                <div class="prod-row">
                    <div class="g-prod">
                        <div>
                            <label class="f-label">Ebook</label>
                            <select class="f-input p-sel">
                                <option value="">-- Select --</option>
                                @foreach($products as $p)
                                <option value="{{ $p->id }}" data-price="{{ $p->pricing_type === 'free' ? 0 : $p->sale_price }}">
                                    {{ $p->name }} ({{ $p->pricing_type === 'free' ? 'Free' : currency().number_format($p->sale_price,0) }})
                                </option>
                                @endforeach
                            </select>
                            <input type="hidden" class="p-hid" name="products[]">
                        </div>
                        <div><label class="f-label">Price</label><input type="text" class="f-input p-price" readonly placeholder="0"></div>
                        <div><label class="f-label">Qty</label><input type="number" class="f-input p-qty" min="1" value="1"></div>
                        <div><label class="f-label">Subtotal</label><input type="text" class="f-input p-sub" readonly placeholder="0" style="color:var(--p);font-weight:700;"></div>
                        <button type="button" class="btn-del p-del" style="margin-top:18px;"><i class="fa fa-trash fa-xs"></i></button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Note -->
    <div class="co-card">
        <div class="co-card-head">
            <div class="co-card-title"><span class="co-card-icon"><i class="fa fa-sticky-note"></i></span> Order Note</div>
        </div>
        <div class="co-card-body">
            <textarea name="notes" class="f-input" rows="3" placeholder="Special instructions...">{{ $order->notes }}</textarea>
        </div>
    </div>
</div>

<!-- RIGHT -->
<div>
  <div class="co-card">
    <div class="co-card-head">
        <div class="co-card-title"><span class="co-card-icon"><i class="fa fa-credit-card"></i></span> Payment Info</div>
    </div>
    <div class="co-card-body">
        <div style="margin-bottom:12px;"><label class="f-label">Method</label>
            <select name="payment_method" class="f-input">
                <option value="cod" {{ $order->payment_method=='cod' ? 'selected':'' }}>Cash on Delivery</option>
                <option value="sslcommerz" {{ $order->payment_method=='sslcommerz' ? 'selected':'' }}>SSL Commerz</option>
                <option value="free" {{ $order->payment_method=='free' ? 'selected':'' }}>Free</option>
            </select>
        </div>

        <div style="margin-bottom:12px;">
            <label class="f-label">Order Status</label>
            <select name="status" class="f-input">
                <option value="pending"    {{ $order->status=='pending'    ? 'selected':'' }}>Pending</option>
                <option value="processing" {{ $order->status=='processing' ? 'selected':'' }}>Processing</option>
                <option value="on the way" {{ $order->status=='on the way' ? 'selected':'' }}>On The Way</option>
                <option value="on hold"    {{ $order->status=='on hold'    ? 'selected':'' }}>On Hold</option>
                <option value="completed"  {{ $order->status=='completed'  ? 'selected':'' }}>Completed</option>
                <option value="cancelled"  {{ $order->status=='cancelled'  ? 'selected':'' }}>Cancelled</option>
            </select>
        </div>

        <div style="margin-bottom:12px;">
            <label class="f-label">Payment Status</label>
            <select name="payment_status" class="f-input">
                <option value="pending" {{ $order->payment_status=='pending' ? 'selected':'' }}>Pending</option>
                <option value="paid"    {{ $order->payment_status=='paid'    ? 'selected':'' }}>Paid</option>
                <option value="unpaid"  {{ $order->payment_status=='unpaid'  ? 'selected':'' }}>Unpaid</option>
            </select>
        </div>

        <div style="margin-bottom:12px;"><label class="f-label">Delivery Charge</label><input type="number" name="delivery_charge" id="delCharge" class="f-input" min="0" value="{{ $order->delivery_charge ?? 0 }}"></div>
        <div style="margin-bottom:12px;"><label class="f-label">Transaction ID</label><input type="text" name="transaction_id" class="f-input" value="{{ $order->transaction_id }}"></div>
        <div style="margin-bottom:12px;"><label class="f-label">Payment Number</label><input type="text" name="payment_number" class="f-input" value="{{ $order->payment_number }}"></div>
        <div style="margin-bottom:12px;"><label class="f-label">Discount Amount</label><input type="number" name="coupon" id="discAmt" class="f-input" min="0" value="{{ $order->coupon ?? 0 }}"></div>
        <div><label class="f-label">Paid Amount</label><input type="number" name="paid" class="f-input" min="0" value="{{ $order->paid ?? 0 }}"></div>
    </div>
</div>

    <div class="co-card">
        <div class="co-card-head">
            <div class="co-card-title"><span class="co-card-icon"><i class="fa fa-calculator"></i></span> Order Summary</div>
        </div>
        <div class="co-card-body">
            <div class="sum-line"><span style="color:var(--muted)">Subtotal</span><span class="sum-val" id="sumSub">{{ currency() }}0</span></div>
            <div class="sum-line"><span style="color:var(--muted)">Delivery</span><span class="sum-val" id="sumDel">{{ currency() }}{{ number_format($order->delivery_charge??0,0) }}</span></div>
            <div class="sum-line"><span style="color:var(--red)">Discount</span><span class="sum-val" id="sumDisc" style="color:var(--red);">- {{ currency() }}{{ number_format($order->coupon??0,0) }}</span></div>
            <div class="grand"><span>Grand Total</span><span class="sum-val" id="sumTot">{{ currency() }}{{ number_format($order->total,0) }}</span></div>
            <button type="submit" class="btn-submit mt-5"><i class="fa fa-save"></i> Update Order</button>
        </div>
    </div>
</div>

</div>
</form>
</div>

<script>
document.getElementById('custSel').addEventListener('change', function() {
    var o = this.options[this.selectedIndex];
    document.getElementById('cPhone').value = o.dataset.phone   || '';
    document.getElementById('cAddr').value  = o.dataset.address || '';
});

document.querySelectorAll('#prodRows .prod-row').forEach(bindRow);
calcTotal();

document.getElementById('addBtn').addEventListener('click', function() {
    var clone = document.importNode(document.getElementById('rowTpl').content, true);
    document.getElementById('prodRows').appendChild(clone);
    var np = document.getElementById('noProd');
    if (np) np.style.display = 'none';
    var rows = document.querySelectorAll('#prodRows .prod-row');
    bindRow(rows[rows.length - 1]);
});

function bindRow(row) {
    var sel  = row.querySelector('.p-sel');
    var hid  = row.querySelector('.p-hid');
    var prEl = row.querySelector('.p-price');
    var qtEl = row.querySelector('.p-qty');
    var sbEl = row.querySelector('.p-sub');
    var rmBtn = row.querySelector('.p-del');

    sel.addEventListener('change', function() {
        var pid   = this.value;
        var price = parseFloat(this.options[this.selectedIndex].dataset.price || 0);
        hid.value  = pid;
        prEl.value = price.toFixed(0);
        sbEl.value = (price * (parseInt(qtEl.value) || 1)).toFixed(0);
        syncNames();
        calcTotal();
    });

    qtEl.addEventListener('input', function() {
        sbEl.value = (parseFloat(prEl.value || 0) * (parseInt(this.value) || 1)).toFixed(0);
        calcTotal();
    });

    rmBtn.addEventListener('click', function() {
        row.remove();
        calcTotal();
    });
}

function syncNames() {
    var idx = 0;
    document.querySelectorAll('#prodRows .prod-row').forEach(function(row) {
        var pid = row.querySelector('.p-sel').value;
        if (!pid) return;
        row.querySelector('.p-hid').name = 'products[' + idx + ']';
        row.querySelector('.p-qty').name = 'quantities[' + idx + ']';
        idx++;
    });
}

function calcTotal() {
    var sym = '{{ currency() }}';
    var sub = 0;
    document.querySelectorAll('#prodRows .p-sub').forEach(function(el) {
        sub += parseFloat(el.value.replace(/,/g, '') || 0);
    });
    var del  = parseFloat(document.getElementById('delCharge').value || 0);
    var disc = parseFloat(document.getElementById('discAmt').value || 0);
    var grand = Math.max(0, (sub + del) - disc);

    document.getElementById('sumSub').textContent  = sym + sub.toFixed(0);
    document.getElementById('sumDel').textContent  = sym + del.toFixed(0);
    document.getElementById('sumDisc').textContent = '- ' + sym + disc.toFixed(0);
    document.getElementById('sumTot').textContent  = sym + grand.toFixed(0);
}
document.getElementById('delCharge').addEventListener('input', calcTotal);
document.getElementById('discAmt').addEventListener('input', calcTotal);

document.getElementById('orderForm').addEventListener('submit', function() {
    syncNames();
});
</script>
@endsection