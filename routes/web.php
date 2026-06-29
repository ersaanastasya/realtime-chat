<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/chat');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/chat', [ChatController::class, 'index'])->name('chat');

    Route::get('/chat/{user}', [ChatController::class, 'show'])->name('chat.show');

    Route::post('/chat/{user}', [ChatController::class, 'send'])->name('chat.send');

});

require __DIR__.'/auth.php';