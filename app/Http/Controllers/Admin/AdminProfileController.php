<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CustomerReview;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminProfileController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

   public function dashboard()
{
    // ================= GLOBAL OVERVIEW =================
    $totalRevenue    = Order::where('payment_status', 'paid')->sum('total');
    $totalOrders     = Order::count();
    $customers       = User::count();
    $new_customers   = User::where('created_at', '>=', Carbon::now()->subDays(7))->count();
    $totalDue        = Order::where('payment_status', 'unpaid')->sum('total');
 
    $todaySales      = Order::whereDate('created_at', today())->sum('total');
    $yesterdaySales  = Order::whereDate('created_at', Carbon::yesterday())->sum('total');
    $salesChange     = $yesterdaySales > 0 ? round((($todaySales - $yesterdaySales) / $yesterdaySales) * 100, 1) : 0;
 
    $todayIncome     = Order::whereDate('created_at', today())->where('payment_status', 'paid')->sum('total');
    $yesterdayInc    = Order::whereDate('created_at', Carbon::yesterday())->where('payment_status', 'paid')->sum('total');
    $incomeChange    = $yesterdayInc > 0 ? round((($todayIncome - $yesterdayInc) / $yesterdayInc) * 100, 1) : 0;
 
    $todayCod        = Order::whereDate('created_at', today())->where('payment_method', 'cod')->sum('total');
    $todayMfs        = Order::whereDate('created_at', today())->whereIn('payment_method', ['bkash', 'nagad'])->sum('total');
 
    // ================= PER-MODULE STATS (shop / ebook / course) =================
    $modules = [];
 
    foreach (['shop', 'ebook', 'course'] as $type) {
 
        $productsCount = Product::where('type', $type)->count();
        $activeCount   = Product::where('type', $type)->where('status', 1)->count();
 
        $ordersQuery   = Order::where('type', $type);
        $ordersCount   = (clone $ordersQuery)->count();
        $revenue       = (clone $ordersQuery)->where('payment_status', 'paid')->sum('total');
        $pending       = (clone $ordersQuery)->where('status', 'pending')->count();
        $completed     = (clone $ordersQuery)->where('status', 'completed')->count();
        $todayTypeSale = (clone $ordersQuery)->whereDate('created_at', today())->sum('total');
 
        $topSelling = OrderItem::select('product_id')
            ->selectRaw('SUM(quantity) as sold_qty, SUM(price * quantity) as sales_amount')
            ->whereHas('order', fn($q) => $q->where('type', $type))
            ->groupBy('product_id')
            ->orderByDesc('sold_qty')
            ->with('product')
            ->limit(5)
            ->get()
            ->filter(fn($row) => $row->product && $row->product->type === $type)
            ->values();
 
        $modules[$type] = [
            'products_count' => $productsCount,
            'active_count'   => $activeCount,
            'orders_count'   => $ordersCount,
            'revenue'        => $revenue,
            'pending'        => $pending,
            'completed'      => $completed,
            'today_sale'     => $todayTypeSale,
            'top_selling'    => $topSelling,
        ];
    }
 
    // ================= SHOP: STOCK HEALTH =================
    $shopProducts      = Product::where('type', 'shop')->where('status', 1)->get(['id', 'name', 'featured_image_1', 'stock']);
    $lowStockProducts  = $shopProducts->filter(fn($p) => $p->stock > 0 && $p->stock <= 10)->take(5);
    $outOfStock        = $shopProducts->filter(fn($p) => $p->stock <= 0)->count();
    $overStock         = $shopProducts->filter(fn($p) => $p->stock > 50)->count();
    $goodStock         = $shopProducts->filter(fn($p) => $p->stock > 10 && $p->stock <= 50)->count();
    $lowStock          = $shopProducts->filter(fn($p) => $p->stock > 0 && $p->stock <= 10)->count();
    $shopStockTotal    = max($shopProducts->count(), 1);
 
    // ================= EBOOK: FREE vs PAID =================
    $freeEbooks = Product::where('type', 'ebook')->where('pricing_type', 'free')->count();
    $paidEbooks = Product::where('type', 'ebook')->where('pricing_type', 'paid')->count();
 
    // ================= COURSE: FREE vs PAID + LESSONS/QUIZ + STUDENTS =================
    $freeCourses       = Product::where('type', 'course')->where('pricing_type', 'free')->count();
    $paidCourses       = Product::where('type', 'course')->where('pricing_type', 'paid')->count();
    $totalLessons      = \App\Models\Lesson::count();
    $totalQuizzes      = \App\Models\Quiz::count();
    $enrolledStudents  = Order::where('type', 'course')->where('payment_status', 'paid')->distinct('user_id')->count('user_id');
 
    // ================= 30-DAY REVENUE TREND (split by module) =================
    $rawSales = Order::selectRaw('type, DATE(created_at) as date, SUM(total) as total')
        ->where('created_at', '>=', Carbon::now()->subDays(29))
        ->groupBy('type', 'date')
        ->get()
        ->groupBy('type');
 
    $chartLabels = [];
    $chartShop   = [];
    $chartEbook  = [];
    $chartCourse = [];
 
    for ($i = 29; $i >= 0; $i--) {
        $date = Carbon::now()->subDays($i)->format('Y-m-d');
        $chartLabels[] = Carbon::now()->subDays($i)->format('d M');
 
        $chartShop[]   = (float) optional(($rawSales['shop']   ?? collect())->firstWhere('date', $date))->total ?? 0;
        $chartEbook[]  = (float) optional(($rawSales['ebook']  ?? collect())->firstWhere('date', $date))->total ?? 0;
        $chartCourse[] = (float) optional(($rawSales['course'] ?? collect())->firstWhere('date', $date))->total ?? 0;
    }
 
    // ================= TOP CUSTOMERS (global) =================
    $topCustomers = Order::with('user')
        ->selectRaw('user_id, SUM(total) as total_sales, SUM(total - COALESCE(paid, 0)) as total_due')
        ->groupBy('user_id')
        ->orderByDesc('total_sales')
        ->limit(5)
        ->get();
 
    return view('admin.dashboard', compact(
        'totalRevenue', 'totalOrders', 'customers', 'new_customers', 'totalDue',
        'todaySales', 'yesterdaySales', 'salesChange',
        'todayIncome', 'incomeChange', 'todayCod', 'todayMfs',
        'modules',
        'lowStockProducts', 'outOfStock', 'overStock', 'goodStock', 'lowStock', 'shopStockTotal',
        'freeEbooks', 'paidEbooks',
        'freeCourses', 'paidCourses', 'totalLessons', 'totalQuizzes', 'enrolledStudents',
        'chartLabels', 'chartShop', 'chartEbook', 'chartCourse',
        'topCustomers'
    ));
}


    public function settings()
    {
        return view('admin.auth.settings');
    }
    public function changePassword()
    {
        return view('admin.auth.change-password');
    }
    public function updateSettings(Request $request)
    {
        $admin = auth('admin')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
        ]);

        $image = $request->hasFile('image') ? ImageHelper::uploadImage($request->file('image')) : null;

        if ($request->hasFile('image') && $admin->image) {
            Storage::disk('public')->delete($admin->image);
        }

        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'image' =>  $image,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $admin = auth('admin')->user();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!\Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match.']);
        }

        $admin->update([
            'password' => \Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function updateCurrency(Request $request)
    {
        $setting = Setting::first();

        $request->validate([
            'currency' => 'required|string'
        ]);

        $setting->currency = $request->currency;
        $setting->save();

       return back()->with('success', 'Currency updated successfully.');

    }
}
