<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;

class EbookOrderController extends Controller
{
    protected $type = 'ebook';

    public function __construct()
    {
        $this->middleware('permission:view order')->only(['allOrders', 'show']);
        $this->middleware('permission:create order')->only(['create', 'store']);
        $this->middleware('permission:edit order')->only(['edit', 'update']);
    }

    public function allOrders()
    {
        $orders = Order::where('type', $this->type)
            ->with(['user', 'orderItems.product'])
            ->latest()
            ->get();

        return view('admin.orders.ebook-orders.all', compact('orders'));
    }

    public function create()
    {
        $users    = User::where('status', 1)->get();
        $products = Product::where('status', 1)->where('type', $this->type)->get();

        return view('admin.orders.ebook-orders.create', compact('users', 'products'));
    }

    public function store(Request $request)
    {
        $isManual = $request->filled('manual_name');

        $request->validate([
            'user_id'      => $isManual ? 'nullable' : 'required|exists:users,id',
            'manual_name'  => $isManual ? 'required|string|max:255' : 'nullable',
            'manual_phone' => $isManual ? 'required|string|max:20'  : 'nullable',
            'address'      => 'nullable|string',
            'products'     => 'required|array|min:1',
            'products.*'   => 'exists:products,id',
            'status'         => 'nullable|in:pending,processing,on the way,on hold,completed,cancelled',
            'payment_status' => 'nullable|in:pending,paid,unpaid',
        ]);

        $items = [];
        $total = 0;

        foreach ($request->products as $idx => $productId) {
            $qty     = $request->quantities[$idx] ?? 1;
            $product = Product::findOrFail($productId);

            $price = $product->pricing_type === 'free' ? 0 : $product->sale_price;
            $total += $price * $qty;

            $items[] = [
                'product_id' => $productId,
                'quantity'   => $qty,
                'price'      => $price,
            ];
        }

        if ($isManual) {
            $existingUser = User::where('phone', $request->manual_phone)->first();
            $userId = $existingUser ? $existingUser->id : User::create([
                'name'     => $request->manual_name,
                'phone'    => $request->manual_phone,
                'address'  => $request->address,
                'email'    => 'manual_' . $request->manual_phone . '_' . time() . '@order.com',
                'password' => bcrypt('password'),
            ])->id;
        } else {
            $userId = $request->user_id;
        }

        $order = Order::create([
            'order_id'        => 'EBK-' . strtoupper(uniqid()),
            'type'            => $this->type,
            'user_id'         => $userId,
            'address'         => $request->address,
            'total'           => ($total + ($request->delivery_charge ?? 0)) - ($request->coupon ?? 0),
            'delivery_charge' => $request->delivery_charge ?? 0,
            'coupon'          => $request->coupon ?? 0,
            'paid'            => $request->paid ?? 0,
            'payment_method'  => $request->payment_method ?? 'cod',
            'transaction_id'  => $request->transaction_id ?? null,
            'payment_number'  => $request->payment_number ?? null,
            'payment_status'  => $request->payment_status ?? 'unpaid',
            'status'          => $request->status ?? 'pending',
            'notes'           => $request->notes,
        ]);

        foreach ($items as $item) {
            $order->orderItems()->create([
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        return redirect()->route('admin.ebook-orders.show', $order->id)
            ->with('success', 'Ebook order created successfully!');
    }

    public function edit($id)
    {
        $order = Order::where('type', $this->type)
            ->with('orderItems.product', 'user')
            ->findOrFail($id);

        $users    = User::where('status', 1)->get();
        $products = Product::where('status', 1)->where('type', $this->type)->get();

        return view('admin.orders.ebook-orders.edit', compact('order', 'users', 'products'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::where('type', $this->type)->with('orderItems')->findOrFail($id);

        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'address'        => 'nullable|string',
            'products'       => 'required|array|min:1',
            'products.*'     => 'exists:products,id',
            'status'         => 'nullable|in:pending,processing,on the way,on hold,completed,cancelled',
            'payment_status' => 'nullable|in:pending,paid,unpaid',
        ]);

        $total = 0;
        $items = [];

        foreach ($request->products as $idx => $productId) {
            $qty     = $request->quantities[$idx] ?? 1;
            $product = Product::findOrFail($productId);

            $price = $product->pricing_type === 'free' ? 0 : $product->sale_price;
            $total += $price * $qty;

            $items[] = [
                'product_id' => $productId,
                'quantity'   => $qty,
                'price'      => $price,
            ];
        }

        $order->update([
            'user_id'         => $request->user_id,
            'address'         => $request->address,
            'total'           => ($total + ($request->delivery_charge ?? 0)) - ($request->coupon ?? 0),
            'delivery_charge' => $request->delivery_charge ?? 0,
            'paid'            => $request->paid ?? 0,
            'coupon'          => $request->coupon ?? 0,
            'payment_method'  => $request->payment_method,
            'transaction_id'  => $request->transaction_id,
            'payment_number'  => $request->payment_number,
            'notes'           => $request->notes,
            'status'          => $request->status ?? $order->status,
            'payment_status'  => $request->payment_status ?? $order->payment_status,
        ]);

        $order->orderItems()->delete();

        foreach ($items as $item) {
            $order->orderItems()->create([
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        return redirect()->route('admin.ebook-orders.show', $order->id)
            ->with('success', 'Ebook order updated successfully!');
    }

    public function show($id)
    {
        $order = Order::where('type', $this->type)
            ->with('orderItems.product', 'user')
            ->findOrFail($id);

        $setting = Setting::first();

        return view('admin.orders.ebook-orders.show', compact('order', 'setting'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $field = $request->field;
        $value = $request->value;

        if (in_array($field, ['status', 'payment_status'])) {
            if ($field === 'payment_status' && $value === 'paid') {
                $order->paid = $order->total;
            }

            $order->$field = $value;
            $order->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }


}