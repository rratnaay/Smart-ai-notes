<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\QuizController;
use App\Http\Middleware\CheckLogin;
use function Laravel\Ai\agent;
use illuminate\support\Str;
use illuminate\http\Request;

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/', [DashboardController::class, 'index'])->middleware(CheckLogin::class);
Route::get('/notes', [NoteController::class, 'index'])->middleware(CheckLogin::class);
Route::get('/quiz', [QuizController::class, 'index'])->middleware(CheckLogin::class);
Route::get('/show-quiz', [QuizController::class, 'show'])->middleware(CheckLogin::class);

Route::get('/playground-ai', function (request $request) {
    $prompt = $request->prompt;
    
    //$response = agent(instructions: 'kamu adalah mentor laravel yang membantu saya belajar pemrograman web. berikan jawaban yang jelas dan mudah di pahami')
        //->prompt('apa itu laravel? jelaskan dengan analogi agar mudah dipahami');
        
    //$html = Str::markdown($response);

    return view('playground-ai');
});