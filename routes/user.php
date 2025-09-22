<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\ProfileController;

Route::group( [ 'prefix' => 'user' , 'middleware' => 'userMiddleware' ], function(){
      Route::get('home',[UserController::class,'userHome'])->name('userHome');
      Route::get('productDetails/{id}',[UserController::class,'productDetails'])->name('userProductDetails');

      Route::post('comment',[UserController::class,'comment'])->name('userComment');
      Route::get('commentDelete/{id}',[UserController::class,'commentDelete'])->name('userCommentDelete');

      Route::post('rating',[UserController::class,'rating'])->name('userRating');
      Route::get('cart',[UserController::class,'cart'])->name('userCart');
      Route::post('addToCard',[UserController::class,'addToCard'])->name('userAddToCard');
      Route::get('cartDelete',[UserController::class,'cartDelete'])->name('userCartDelete');

      Route::get('paymentPage',[UserController::class,'paymentPage'])->name('userPaymentPage');
      Route::get('tempStorage',[UserController::class,'tempStorage'])->name('userTempStorage');

      Route::post('order',[UserController::class,'order'])->name('userOrder');
      Route::get('orderList',[UserController::class,'orderList'])->name('userOrderList');

      Route::get('contact', [UserController::class, 'contactPage'])->name('userContactPage');
      Route::post('storeContact', [UserController::class, 'storeContact'])->name('userStoreContact');

    Route::group(['prefix' => 'user-profile'], function () {
        Route::get('password/change', [ProfileController::class, 'changePassword'])->name('userProfileChangePassword');
        Route::post('password/change', [ProfileController::class, 'changePasswordAction'])->name('userProfileChangePasswordAction');

        Route::get('edit', [ProfileController::class, 'editProfile'])->name('userProfileEdit');
        Route::post('update', [ProfileController::class, 'updateProfile'])->name('userProfileUpdate');
    });

});
