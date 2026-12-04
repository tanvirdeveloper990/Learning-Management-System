<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttemptFile extends Model
{
    protected $guarded = [];

    public function attempt()
    {
        return $this->belongsTo(QuizUserAttempt::class, 'attempt_id');
    }

    public function humanSize(): string
    {
        return format_file_size($this->size);
    }

    public function extension(): string
    {
        return strtolower(pathinfo($this->original_name ?? $this->file_path, PATHINFO_EXTENSION));
    }
}
