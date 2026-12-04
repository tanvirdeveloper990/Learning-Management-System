<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class UserShopOrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->where(function ($q) {
                // type field na thakle (purano shop order) o dhorbe, ebook/course bad diye
                $q->where('type', 'shop')->orWhereNull('type');
            })
            ->with(['orderItems.product'])
            ->latest()
            ->paginate(10);

        return view('user.shop-orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->where(function ($q) {
                $q->where('type', 'shop')->orWhereNull('type');
            })
            ->with(['orderItems.product'])
            ->findOrFail($id);

        return view('user.shop-orders.show', compact('order'));
    }
}