<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'hello afif, kita akan belajar docker bersama-sama!';
});
Route::get('/tasks', function () {
    return [
        ['id' => 1, 'title' => 'Belajar Docker'],
        ['id' => 2, 'title' => 'Docker + Laravel'],
        ['id' => 3, 'title' => 'DEV MODE dulu'],
    ];
});
