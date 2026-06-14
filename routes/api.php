<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// ดึง user ที่ active เรียงล่าสุด
Route::get('/users', [UserController::class, 'index']);


// รับข้อมูล name,email,password
Route::post('/users', [UserController::class, 'store']);