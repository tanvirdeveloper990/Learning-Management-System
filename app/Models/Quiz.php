<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('serial');
    }


    public function fileQuestions()
    {
        return $this->hasMany(QuizQuestion::class)->where('type', 'file')->orderBy('serial');
    }

    public function attempts()
    {
        return $this->hasMany(QuizUserAttempt::class);
    }

    // কুইজে কোনো 'file' টাইপ প্রশ্ন থাকলে পুরো কুইজটাই file-based ধরা হয়
    // (file আর MCQ/Written একই কুইজে মেশানো যায় না — QuizQuestionController এ enforce করা)
    public function isFileBased(): bool
    {
        if ($this->relationLoaded('questions')) {
            return $this->questions->contains('type', 'file');
        }

        return $this->questions()->where('type', 'file')->exists();
    }

    public function scopeFileBased($query)
    {
        return $query->whereHas('questions', fn($q) => $q->where('type', 'file'));
    }

    public function durationMinutes()
    {
        if (!$this->duration) return 15; 

        preg_match('/\d+/', $this->duration, $matches);
        return $matches ? (int) $matches[0] : 15;
    }
}