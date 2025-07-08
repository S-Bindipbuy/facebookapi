<?php

use App\Http\Controllers\MasterPageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\RegesterController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ImageController;
use App\Models\AccountFacebook;
use Illuminate\Support\Facades\Route;
//Middleware check login
Route::middleware(App\Http\Middleware\checklogin::class)->group(function () {
    Route::get('/profile', function () {
        return view('Postpage.profile');
    });
    Route::put('updateprofile', [RegesterController::class, 'updateProfile'])->name('updateprofile');
    Route::get('/allpost', function () {
        return view('Postpage.allpost');
    });
    Route::get('/downloard', function () {
        return view('Postpage.downloard');
    });
    Route::get('/clone', function () {
        return view('Postpage.clone');
    });
    Route::get('/delete', function () {
        return view('Postpage.delete');
    });
    Route::get('/textpost', function () {
        return view('Postpage.textpost',["showaccount"=>Auth::user()->getfbaccount]);
    });
    Route::post('/textpost', [PostController::class, 'postText']);
    Route::get('postvideo', function () {
        return view('Postpage.videope',["showaccount"=>Auth::user()->getfbaccount]);
    });
    Route::post('Uploadvideo', [FacebookController::class, "uploadVideo"]);
    Route::get('/postphoto', function () {
        return view('Postpage.postphoto',["showaccount"=>Auth::user()->getfbaccount]);
    });
    Route::post('postphoto', [FacebookController::class, "uploadPhoto"]);
    Route::get('/account', function () {
    return view('Postpage.account');
    });
    Route::get("/showaccount", [AccountController::class, 'showaccount']);
    Route::get("/account", [AccountController::class, 'index']);
    Route::post('/deleteaccount',[AccountController::class,'deleteaccount']);
    Route::post('/saveaccount',[AccountController::class,'saveaccount']);
});



Route::get('/addimage', [ImageController::class, 'showimage']);
Route::post('/upload-image', [ImageController::class, 'upload']);



//login and logout form
Route::get('/', function () {
    return view('Postpage.home');
});
Route::get('/contact', function () {
    return view('Postpage.contact');
});
Route::get('/plan', function () {
    return view('Postpage.plan');
});
Route::get('/login', function () {
    return view('Postpage.login');
})->name("login");
Route::post('login', [RegesterController::class, 'login']);
Route::post('logout', [RegesterController::class, 'logout'])->name("logout");
Route::get('/regester', function () {
    return view('Postpage.regester');
})->name("register");
Route::post('/regester', [RegesterController::class, 'register']);

