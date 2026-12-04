<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizUserAttempt extends Model
{
    protected $table = 'quiz_user_attempts';

    protected $guarded = [];

    protected $casts = [
        'started_at'   => 'datetime',
        'expires_at'   => 'datetime',
        'submitted_at' => 'datetime',
        'reviewed_at'  => 'datetime',
        'marks'        => 'decimal:2',
        'full_marks'   => 'decimal:2',
    ];

    // file-based কুইজে আপলোড বন্ধ হওয়ার পরেও চলমান বড় আপলোড শেষ হওয়ার জন্য একটু সময় (সেকেন্ড)
    public const UPLOAD_GRACE_SECONDS = 60;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function files()
    {
        return $this->hasMany(QuizAttemptFile::class, 'attempt_id');
    }

    public function isReviewed(): bool
    {
        return !is_null($this->marks);
    }

    // file-based কুইজে এখনো ফাইল আপলোড করা যাবে কিনা
    public function canUpload(): bool
    {
        return $this->status === 'in_progress'
            && now()->lessThanOrEqualTo($this->expires_at->copy()->addSeconds(self::UPLOAD_GRACE_SECONDS));
    }

    // মার্কস সুন্দর করে দেখানো (যেমন 18 / 20)
    public function marksLabel(): string
    {
        if (!$this->isReviewed()) return '—';

        $fmt = fn($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');

        return $this->full_marks ? $fmt($this->marks) . ' / ' . $fmt($this->full_marks) : $fmt($this->marks);
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function answers()
    {
        return $this->hasMany(QuizUserAttemptAnswer::class, 'attempt_id');
    }

    public function isExpired()
    {
        return now()->greaterThan($this->expires_at);
    }

    public function remainingSeconds()
    {
        return max(0, now()->diffInSeconds($this->expires_at, false));
    }
}