<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\GeneralSettingsController as AdminGeneralSettingsController;

///// Order Stages
// use App\Http\Controllers\Admin\UserController as AdminUserController;

////new master   

use App\Http\Controllers\Admin\Master\MasterProductStageController as AdminMasterProductStageController;
use App\Http\Controllers\Admin\Master\CustomerController as AdminCustomerController;

////// Website
Route::get('/',[AdminLoginController::class,'login'])->name('web.homepage');


////////////  Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['web'])->group(function () {
    Route::get('/',[AdminLoginController::class,'login'])->name('login');
    Route::post('/post-admin',[AdminLoginController::class,'postLogin'])->name('postLogin');

    Route::middleware([checkAdminLogin::class])->group(function(){

        Route::get('/logout',[AdminLoginController::class,'logout'])->name('logout');
        Route::get('/dashboard',[AdminDashboardController::class,'dashboard'])->name('dashboard');

        Route::prefix('/user')->name('user.')->group(function () {
            Route::get('/index',[AdminUserController::class,'index'])->name('index');
            Route::get('/indexList',[AdminUserController::class,'indexList'])->name('indexList');
            Route::get('/create',[AdminUserController::class,'create'])->name('create');
            Route::post('/store',[AdminUserController::class,'store'])->name('store');
        });
        
        
        Route::prefix('master/customers')->name('master.customer.')->group(function () {
            Route::get('/index',[AdminCustomerController::class,'index'])->name('index');
            Route::get('/indexList',[AdminCustomerController::class,'indexList'])->name('indexList');
            Route::get('/create',[AdminCustomerController::class,'create'])->name('create');
            Route::post('/store',[AdminCustomerController::class,'store'])->name('store');
            Route::get('/edit',[AdminCustomerController::class,'edit'])->name('edit');
            Route::post('/update',[AdminCustomerController::class,'update'])->name('update');
            Route::get('/delete',[AdminCustomerController::class,'delete'])->name('delete');
        }); 

        Route::get('edit-profile',[AdminUserController::class,'profileEdit'])->name('user.profileEdit');
        Route::post('profile-update',[AdminUserController::class,'profileUpdate'])->name('user.profileUpdate');
        Route::prefix('master/settings')->name('settings.')->group(function () {
            Route::get('/edit',[AdminGeneralSettingsController::class,'edit'])->name('edit');
            Route::post('/update',[AdminGeneralSettingsController::class,'update'])->name('update');
        });
        

    });
});


