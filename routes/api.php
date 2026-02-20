<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Models\User;

Route::get('/user', function (Request $request) {
    $user = User::get();
    return response()->json($user);
});//->middleware('auth:sanctum');

Route::post('add-user',[UserController::class, 'store']);
Route::get('show-user/{id}',[UserController::class, 'show']);
Route::put('update-user/{id}',[UserController::class, 'update']);
Route::delete('delete-user/{id}', [UserController::class, 'destroy']);

Route::post('login',[AuthController::class,'login']);