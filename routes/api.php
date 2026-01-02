<?php

use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/items', fn() => Item::all());
    Route::post('/items', fn(Request $r) => Item::create($r->all()));
});

