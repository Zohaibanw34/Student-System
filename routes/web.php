<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-route', function () {
    return 'Test route works!';
});

Route::resource('students', StudentController::class);
