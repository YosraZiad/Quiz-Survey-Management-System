<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizSurvey extends Model
{
   
    protected $table = 'quizzes_surveys';
    protected $fillable = [
        'title',
        'type',
        'description',
        'publish_at',
        'created_by',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class, 'quiz_survey_id');
    }
}