<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizUserAttemptAnswer extends Model
{
    protected $table = 'quiz_user_attempt_answers';

    protected $guarded = [];

    public function attempt()
    {
        return $this->belongsTo(QuizUserAttempt::class, 'attempt_id');
    }

    public function question()
    {
        return $this->belongsTo(QuizQuestion::class, 'quiz_question_id');
    }

    public function selectedOption()
    {
        return $this->belongsTo(QuizOption::class, 'quiz_option_id');
    }
}