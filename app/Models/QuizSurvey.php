<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizSurvey extends Model
{

public function questions()
{
    return $this->hasMany(Question::class, 'quiz_survey_id');
}
}
