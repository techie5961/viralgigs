<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersDashboardController;
use App\Http\Controllers\UsersPostRequestController;
use App\Http\Middleware\UserLoggedInMiddleware;
use App\Http\Controllers\AdminsDashboardController;
use App\Http\Controllers\AdminsPostRequestController;
use Illuminate\Support\Facades\Hash;
use App\Http\Middleware\AdminLoggedInMiddleware;

Route::get('hash', function () {
    return Hash::make(request()->input('password'));
});
route::get('login',[
    UsersDashboardController::class,'Login'
]);
route::get('register',[
    UsersDashboardController::class,'Register'
]);
Route::post('users/post/register/process',[
    UsersPostRequestController::class,'Register'
]);
Route::post('users/post/login/process',[
    UsersPostRequestController::class,'Login'
]);

// prefix users
Route::prefix('users')->group(function(){
   Route::middleware([UserLoggedInMiddleware::class])->group(function(){
     Route::get('dashboard',[
        UsersDashboardController::class,'Dashboard'
    ]);
   });
});



// prefix admins
Route::prefix('admins')->group(function(){
    Route::get('login',[
        AdminsDashboardController::class,'Login'
    ]);
    // admin must be logged in
    Route::middleware([AdminLoggedInMiddleware::class])->group(function(){
        Route::get('dashboard',[
        AdminsDashboardController::class,'Dashboard'
        ]);
    });

    // prefix post
    Route::prefix('post')->group(function(){
        Route::post('login/process',[
    AdminsPostRequestController::class,'Login'
]);
    });
});
