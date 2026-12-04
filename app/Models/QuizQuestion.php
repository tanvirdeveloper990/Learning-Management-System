<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    protected $guarded = [];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options()
    {
        return $this->hasMany(QuizOption::class);
    }

    // type = file হলে অ্যাডমিনের দেওয়া প্রশ্নের ফাইলগুলো
    public function files()
    {
        return $this->hasMany(QuizQuestionFile::class, 'quiz_question_id');
    }

    public function isFileType(): bool
    {
        return $this->type === 'file';
    }

    // MCQ প্রশ্নের সঠিক answer বের করার helper
    public function correctOption()
    {
        return $this->hasOne(QuizOption::class)->where('is_correct', true);
    }
}