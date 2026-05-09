<?php

use App\Http\Controllers\StudentController;
Route::resource('students', StudentController::class);

Route::get('/', function () {
    return view('welcome');
});
