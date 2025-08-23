<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => to_route('post.index'));

Route::resource('post', PostController::class)
    ->only('index', 'store', 'update', 'destroy');
