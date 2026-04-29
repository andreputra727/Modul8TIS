<?php

use App\Http\Controllers\PublicPostController;
use Illuminate\Support\Facades\Route;

Route::get('/public-posts', [PublicPostController::class, 'getAllPosts']);