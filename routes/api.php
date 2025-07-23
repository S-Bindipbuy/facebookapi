<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
Route::post("/upload_video",[PostController::class,"uploadvideo"]);
Route::get('/getpage/{id}',[PostController::class,"getpage"]);
