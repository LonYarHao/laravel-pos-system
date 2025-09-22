<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SaleInfoController;


Route::group( [ 'prefix' => 'admin' , 'middleware' => 'adminMiddleware' ], function(){
    //   Route::get('category',[AdminController::class,'adminCategory'])->name('adminCategory');
     Route::get('dashboard',[AdminController::class,'dashboard'])->name('admin#dashboard');

     Route::group( [ 'prefix' => 'category' ], function(){
        Route::get( 'list' ,[CategoryController::class, 'list' ])->name('categoryList');
        Route::get( 'create' ,[CategoryController::class, 'create' ])->name('categoryCreate');
        Route::get( 'delete/{id}' ,[CategoryController::class, 'delete' ])->name('categoryDelete');
        Route::get( 'edit/{id}' ,[CategoryController::class, 'edit' ])->name('categoryEdit');
        Route::get( 'update/{id}' ,[CategoryController::class, 'update' ])->name('categoryUpdate');
     } );


     Route::group( [ 'prefix' => 'product' ], function(){
       Route::get( 'createPage' ,[ProductController::class, 'createPage' ])->name('productCreatePage');
       Route::post( 'create' ,[ProductController::class, 'create' ])->name('productCreate');
       Route::get( 'list/{action?}' ,[ProductController::class, 'list' ])->name('productList');
       Route::get( 'delete/{id}' ,[ProductController::class, 'delete' ])->name('productDelete');
       Route::get( 'edit/{id}' ,[ProductController::class, 'edit' ])->name('productEdit');
       Route::post( 'update' ,[ProductController::class, 'update' ])->name('productUpdate');
       Route::get('detail/{id}', [ProductController::class, 'detail'])->name('productDetail');

     } );

      Route::group( [ 'prefix' => 'profile' ], function(){
        Route::get('changePassword' ,[ProfileController::class, 'changePassword'])->name('profileChangePassword');
        Route::post('changePassword' ,[ProfileController::class, 'changePasswordAction'])->name('profileChangePasswordAction');
        Route::get('editProfile' ,[ProfileController::class, 'editProfile'])->name('profileEdit');
        Route::post('updateProfile' ,[ProfileController::class, 'updateProfile'])->name('profileUpdate');

     } );

    // Route::prefix('superAdminMiddleware')->group(function () {


    Route::middleware('superAdminMiddleware')->group(function(){
       Route::prefix('payment')->group(function () {
        Route::get('list', [PaymentController::class, 'list'])->name('paymentList');
        Route::get('create', [PaymentController::class, 'createPage'])->name('paymentCreatePage');
        Route::post('create', [PaymentController::class, 'create'])->name('paymentCreate');
        Route::get('edit/{id}', [PaymentController::class, 'edit'])->name('paymentEditPage');
        Route::post('update/{id}', [PaymentController::class, 'update'])->name('paymentUpdate');
        Route::get('delete/{id}', [PaymentController::class, 'delete'])->name('paymentDelete');
        });
       Route::prefix('account')->group(function () {
         Route::get( 'createAdmin' ,[AdminController::class, 'createAdmin' ])->name('createNewAdmin');
         Route::post( 'createNewAdmin' ,[AdminController::class, 'createNewAdmin' ])->name('createNewAdminAccount');
         Route::get( 'adminList' ,[AdminController::class, 'adminList' ])->name('checkAdminList');
         Route::get( 'adminDelete/{id}' ,[AdminController::class, 'adminDelete' ])->name('adminDelete');

         Route::get( 'userList' ,[AdminController::class, 'userList' ])->name('checkUserList');
         Route::get( 'userDelete/{id}' ,[AdminController::class, 'userDelete' ])->name('userDelete');
       });
    });
      Route::group( [ 'prefix' => 'order' ], function(){
         Route::get('list', [OrderController::class, 'orderList'])->name('adminOrderList');
         Route::get('detail/{orderCode}', [OrderController::class, 'orderDetail'])->name('adminOrderDetail');
         Route::get('reject', [OrderController::class, 'orderReject'])->name('adminOrderReject');

         Route::get('confirm', [OrderController::class, 'orderConfirm'])->name('adminOrderConfirm');
         Route::get('statusChange', [OrderController::class, 'orderStatusChange'])->name('adminOrderStatusChange');

        });

         Route::group( [ 'prefix' => 'sale' ], function(){
            Route::get('list', [SaleInfoController::class, 'saleList'])->name('adminSaleList');

        });

    });
