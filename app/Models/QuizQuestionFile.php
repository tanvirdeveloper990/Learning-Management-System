<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizQuestionFile extends Model
{
    protected $guarded = [];

    public function question()
    {
        return $this->belongsTo(QuizQuestion::class, 'quiz_question_id');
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
