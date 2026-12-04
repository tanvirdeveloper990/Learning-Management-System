<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserEbookOrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->where('type', 'ebook')
            ->with(['orderItems.product'])
            ->latest()
            ->paginate(10);

        return view('user.ebooks.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->where('type', 'ebook')
            ->with(['orderItems.product'])
            ->findOrFail($id);

        return view('user.ebooks.show', compact('order'));
    }

    // ✅ Ebook file secure download
    public function download($orderId, $productId)
    {
        // Order টা এই user এরই কিনা, এবং paid কিনা — নিশ্চিত করা
        $order = Order::where('id', $orderId)
            ->where('user_id', Auth::id())
            ->where('type', 'ebook')
            ->where('payment_status', 'paid')
            ->firstOrFail();

        // এই order এর ভেতরে আসলেই এই product আছে কিনা check করা
        $orderItem = OrderItem::where('order_id', $order->id)
            ->where('product_id', $productId)
            ->with('product')
            ->firstOrFail();

        $product = $orderItem->product;

        if (!$product || !$product->ebook_file || !Storage::disk('public')->exists($product->ebook_file)) {
            return back()->with('error', 'Ebook file পাওয়া যায়নি।');
        }

        $originalName = $product->name . '.' . pathinfo($product->ebook_file, PATHINFO_EXTENSION);

        return Storage::disk('public')->download($product->ebook_file, $originalName);
    }
}