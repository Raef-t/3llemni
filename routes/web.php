<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/welcome-text', function () {
    return 'ولكم';
});

Route::post('/login', [AuthController::class, 'login']);


