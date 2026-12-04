<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailCampaign extends Model
{
    protected $guarded = [];

    protected $casts = [
        'purchased_from' => 'date',
        'purchased_to'   => 'date',
        'completed_at'   => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function recipients()
    {
        return $this->hasMany(EmailCampaignRecipient::class);
    }

    public function sender()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function pendingCount(): int
    {
        return max(0, $this->total - $this->sent - $this->failed);
    }

    public function progressPercent(): int
    {
        return $this->total ? (int) floor(($this->sent + $this->failed) / $this->total * 100) : 100;
    }

    // প্রাপক অনুযায়ী {name}, {course} বসিয়ে দেওয়া
    public function personalize(string $text, ?string $name): string
    {
        return strtr($text, [
            '{name}'   => e($name ?: 'Student'),
            '{course}' => e($this->product->name ?? ''),
        ]);
    }
}
