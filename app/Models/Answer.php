<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = [
        'question_id',
        'user_id',
        'answer_text',
        'created_at',
    ];
    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
