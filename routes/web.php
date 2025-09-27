<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizSurveyController;
use App\Http\Controllers\QuestionController;
Route::get('/', function () {
    return view('welcome');
});
Route::resource('quizzes-surveys', QuizSurveyController::class);
Route::resource('questions', QuestionController::class);
