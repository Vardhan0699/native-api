<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\admin\CompanyController;
use App\Http\Controllers\admin\PrizeController;
use App\Http\Controllers\admin\ResultController;
use App\Http\Controllers\admin\TimeSlotController;
use App\Http\Controllers\user\Auth\LoginController;
use App\Http\Controllers\user\Auth\RegisterController;
use App\Http\Controllers\user\PredictionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Route::post('/register', [AuthController::class, 'register']);
// Route::post('/login', [AuthController::class, 'login']);
// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('/user', [AuthController::class, 'user']);
//     Route::post('/logout', [AuthController::class, 'logout']);
//     Route::delete('/user/delete', [AuthController::class, 'deleteUser']);
// });

// Public route
Route::post('/admin/register', [AuthController::class, 'register']);
Route::post('/admin/login', [AuthController::class, 'login']);

// Protected routes (for authenticated admins)
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::put('/change-password', [AuthController::class, 'changePassword']);

    Route::get('/show-companies', [CompanyController::class, 'index']);
    Route::get('/company/{id}', [CompanyController::class, 'show']);
    Route::post('/store-company', [CompanyController::class, 'store']);
    Route::put('/update-company/{id}', [CompanyController::class, 'update']);
    Route::delete('/delete-company/{id}', [CompanyController::class, 'destroy']);

    Route::post('/companies/{id}/slots', [TimeSlotController::class, 'store']);
    Route::delete('/slots/{id}', [TimeSlotController::class, 'destroy']);

    Route::get('/prizes', [PrizeController::class, 'show']);
    // Route::put('/update-prizes', [PrizeController::class, 'update']);
    Route::put('/update-prizes/{id}', [PrizeController::class, 'updateSingle']);
    Route::get('/prizes/history', [PrizeController::class, 'history']);

    Route::post('/upload-result', [ResultController::class, 'uploadResult']);

});


Route::post('user/register', [RegisterController::class, 'register']);
Route::post('user/login', [LoginController::class, 'login']);

Route::middleware(['auth:sanctum', 'user'])->prefix('user')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout']);

    Route::post('/predict', [PredictionController::class, 'storePrediction']);
});


