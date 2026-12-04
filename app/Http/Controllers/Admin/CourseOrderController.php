<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;

class CourseOrderController extends Controller
{
    protected $type = 'course';

    public function __construct()
    {
        $this->middleware('permission:view order')->only(['index', 'show']);
        $this->middleware('permission:edit order')->only('updateStatus');
    }

    public function index()
    {
        $orders = Order::where('type', $this->type)
            ->with(['user', 'orderItems.product'])
            ->latest()
            ->get();

        return view('admin.orders.course-orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('type', $this->type)
            ->with('orderItems.product', 'user')
            ->findOrFail($id);

        $setting = Setting::first();

        return view('admin.orders.course-orders.show', compact('order', 'setting'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_unless($order->type === $this->type, 404);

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