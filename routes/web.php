<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'hello afif, kita akan belajar docker bersama-sama!';
});

Route::resource('tasks',TaskController::class);
