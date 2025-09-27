<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'quiz_survey_id',
        'text',
        'type',
        'options',
    ];
    public function quizSurvey()
    {
        return $this->belongsTo(QuizSurvey::class, 'quiz_survey_id');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class, 'question_id');
    }
}
