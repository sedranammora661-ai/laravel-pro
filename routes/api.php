<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthControllerApi;
use App\Http\Controllers\PostControllerApi;
use App\Http\Controllers\CommentControllerApi;

Route::prefix('v1')->group(function () {


    Route::get('/posts', [PostControllerApi::class, 'index']);
    Route::get('/posts/{post}', [PostControllerApi::class, 'show']);

    Route::post('/auth/login', [AuthControllerApi::class, 'login']);

    Route::middleware('api.token')->group(function () {
        Route::get('/me', [AuthControllerApi::class, 'me']);
        Route::post('/auth/logout', [AuthControllerApi::class, 'logout']);

        Route::post('/posts', [PostControllerApi::class, 'store']);
        Route::put('/posts/{post}', [PostControllerApi::class, 'update']);
        Route::delete('/posts/{post}', [PostControllerApi::class, 'destroy']);
        Route::post('/posts/{post}/comments', [CommentControllerApi::class, 'store']);
        Route::put('/comments/{comment}', [CommentControllerApi::class, 'update']);
        Route::delete('/comments/{comment}', [CommentControllerApi::class, 'destroy']);

    });
});
