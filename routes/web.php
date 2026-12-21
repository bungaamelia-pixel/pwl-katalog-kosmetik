<?php

use App\Models\Cosmetic;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'cosmetics' => Cosmetic::orderBy('id')->get(),
    ]);
});
