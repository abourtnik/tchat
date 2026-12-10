<?php

use App\Http\Middleware\AuthUser;
use Illuminate\Support\Facades\Route;

Route::view('/', 'app')->name('app')->middleware(AuthUser::class);
