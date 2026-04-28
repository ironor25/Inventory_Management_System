<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\UserController;



Route::get('/', function () {
    return view('welcome');
});


Route::get('signin', [AuthController::class, 'signin'])->name('signin');
Route::post('verifyLogin', [AuthController::class, 'verifyLoginCredentials'])->name('verifyLoginCredentials');
Route::get('signup', [AuthController::class, 'signup'])->name('signup');
Route::post('store', [AuthController::class, 'store'])->name('store');

Route::group(['prefix' => 'account', 'middleware' => 'auth'], function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('userDashboard', [DashboardController::class, 'userDashboard'])->name('userDashboard');
    Route::get('adminDashboard',[DashboardController::class,'adminDashboard'])->name('adminDashboard');
    


    Route::group(['prefix' => 'users', 'as' => 'users.'], function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/transactions',[UserController::class,'getTransaction'])->name('getTransaction');
        // Route::post('/', [UserController::class, 'store'])->name('store');
        // Route::get('/{user_id}', [UserController::class, 'edit'])->name('edit');
        // Route::put('update/{user_id}', [UserController::class, 'update'])->name('update');
        // Route::delete('/{user_id}', [UserController::class, 'destroy'])->name('delete');
    });

    Route::group(['prefix'=>'admin','as'=>'admin.'],function(){
        Route::get('/',[AdminController::class,'index'])->name('index');
        
        // Route::post('/',[AdminController::class,'store'])->name('store');
        // Route::get('/{user_id}',[AdminController::class,'edit'])->name('edit');
        // Route::put('/update/{user_id}',[AdminController::class,'update'])->name('update');
        // Route::delete('/{user_id}',[AdminController::class,'destroy'])->name('delete');
    });

});
