<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LiveClass extends Model
{
    protected $guarded = [];

    protected $casts = [
        'start_at'     => 'datetime',
        'end_at'       => 'datetime',
        'enroll_start' => 'date',
        'enroll_end'   => 'date',
    ];


    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /* ==================== Status ==================== */

    public function status(): string
    {
        $now = now();

        if ($now->greaterThan($this->end_at)) return 'ended';
        if ($now->greaterThanOrEqualTo($this->start_at)) return 'live';

        return 'upcoming';
    }

    // লিংক দেওয়া থাকলেই Join করা যাবে — ক্লাস শেষ না হওয়া পর্যন্ত
    public function isJoinable(): bool
    {
        return $this->meeting_link && now()->lessThanOrEqualTo($this->end_at);
    }

    public function durationLabel(): string
    {
        $mins = $this->start_at->diffInMinutes($this->end_at);
        $h = intdiv($mins, 60);
        $m = $mins % 60;

        return trim(($h ? $h . ' ঘণ্টা ' : '') . ($m ? $m . ' মিনিট' : ''));
    }

    // লিংক দেখে প্ল্যাটফর্ম চেনা (আইকন / নাম দেখানোর জন্য)
    public function platform(): array
    {
        $link = strtolower((string) $this->meeting_link);

        return match (true) {
            str_contains($link, 'meet.google')  => ['Google Meet', 'fa-video', '#16a34a'],
            str_contains($link, 'zoom.')        => ['Zoom', 'fa-video', '#2563eb'],
            str_contains($link, 'teams.')       => ['MS Teams', 'fa-users', '#6264a7'],
            str_contains($link, 'youtube.') || str_contains($link, 'youtu.be') => ['YouTube Live', 'fa-play', '#dc2626'],
            str_contains($link, 'facebook.')    => ['Facebook Live', 'fa-play', '#1877f2'],
            $link !== ''                        => ['Live Link', 'fa-link', '#7c3aed'],
            default                             => ['', 'fa-link-slash', '#9ca3af'],
        };
    }

    /* ==================== Enrollment window ==================== */

    // কেনার তারিখ = payment_date (না থাকলে অর্ডারের তারিখ)
    private const PURCHASE_DATE_SQL = 'DATE(COALESCE(orders.payment_date, orders.created_at))';

    // শুধু সেই ক্লাসগুলো, যেগুলোর enrollment window এর মধ্যে এই ছাত্র কোর্সটা (paid) কিনেছে
    public function scopeVisibleToUser(Builder $query, int $userId): Builder
    {
        return $query->where('live_classes.status', 1)
            ->whereExists(function ($q) use ($userId) {
                $q->select(DB::raw(1))
                    ->from('order_items')
                    ->join('orders', 'orders.id', '=', 'order_items.order_id')
                    ->whereColumn('order_items.product_id', 'live_classes.product_id')
                    ->where('orders.user_id', $userId)
                    ->where('orders.payment_status', 'paid')
                    ->whereRaw(self::PURCHASE_DATE_SQL . ' BETWEEN live_classes.enroll_start AND live_classes.enroll_end');
            });
    }

    // কতজন ছাত্র এই ক্লাসটা দেখতে পাবে (অ্যাডমিন প্যানেলে দেখানোর জন্য)
    public function eligibleStudentsCount(): int
    {
        return Order::where('payment_status', 'paid')
            ->whereNotNull('user_id')
            ->whereHas('orderItems', fn($q) => $q->where('product_id', $this->product_id))
            ->whereRaw(self::PURCHASE_DATE_SQL . ' BETWEEN ? AND ?', [
                $this->enroll_start->toDateString(),
                $this->enroll_end->toDateString(),
            ])
            ->distinct('user_id')
            ->count('user_id');
    }
}
