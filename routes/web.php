<?php

use App\Http\Controllers\RecordsController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/records', 301);
Route::resource('records', RecordsController::class);
