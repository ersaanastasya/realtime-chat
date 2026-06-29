<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;


Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])
    ->name('chat');

    Route::get('/chat/{user}',
        [ChatController::class,'show'])
        ->name('chat.show');

    Route::post('/chat/{user}',
    [ChatController::class,'send'])
    ->name('chat.send');
});

require __DIR__.'/auth.php';
