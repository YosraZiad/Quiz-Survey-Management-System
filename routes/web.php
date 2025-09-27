<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizSurveyController;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('quizzes-surveys', QuizSurveyController::class);
