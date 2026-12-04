<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * একটা কোর্স নির্দিষ্ট তারিখের মধ্যে (paid) কিনেছে এমন ছাত্রদের খুঁজে বের করে।
 * কেনার তারিখ = payment_date, না থাকলে অর্ডারের তারিখ।
 */
class CourseStudentFinder
{
    // এগুলো আসল ইনবক্স না (seed / dummy অ্যাকাউন্ট) — ইমেইল পাঠানো হবে না
    private const UNDELIVERABLE_DOMAINS = ['example.com', 'example.org', 'example.net', 'test.com', 'mailinator.com'];

    /**
     * @return Collection<int, object{id:int,name:?string,email:?string,phone:?string,purchased_at:string,deliverable:bool,reason:?string}>
     */
    public function find(int $productId, string $from, string $to): Collection
    {
        $rows = DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->join('users', 'users.id', '=', 'orders.user_id')
            ->where('order_items.product_id', $productId)
            ->where('orders.payment_status', 'paid')
            ->whereRaw('DATE(COALESCE(orders.payment_date, orders.created_at)) BETWEEN ? AND ?', [$from, $to])
            ->groupBy('users.id', 'users.name', 'users.email', 'users.phone')
            ->orderBy('purchased_at')
            ->get([
                'users.id', 'users.name', 'users.email', 'users.phone',
                DB::raw('MIN(COALESCE(orders.payment_date, orders.created_at)) as purchased_at'),
            ]);

        return $rows->map(function ($u) {
            $reason = $this->undeliverableReason($u->email);
            $u->deliverable = $reason === null;
            $u->reason = $reason;
            return $u;
        });
    }

    private function undeliverableReason(?string $email): ?string
    {
        $email = trim((string) $email);

        if ($email === '') return 'ইমেইল নেই';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return 'ইমেইল সঠিক না';

        $domain = strtolower(substr(strrchr($email, '@'), 1));
        if (in_array($domain, self::UNDELIVERABLE_DOMAINS, true)) return 'ডামি ইমেইল';

        return null;
    }
}
