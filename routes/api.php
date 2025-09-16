<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\{
    AuthController, PasswordResetController, BlogController,
    EventController, DonationController, BloodRequestController,
    ContactController, AdminController, HospitalController
};

// Public
Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/password/email',[PasswordResetController::class,'sendResetLink']);
Route::post('/password/reset',[PasswordResetController::class,'resetPassword']);

Route::get('/blogs',[BlogController::class,'index']);
Route::get('/events',[EventController::class,'index']);
Route::post('/contact',[ContactController::class,'store']);

// Protected
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout',[AuthController::class,'logout']);
    Route::get('/profile',[AuthController::class,'profile']);

    Route::post('/blogs',[BlogController::class,'store']);
    Route::post('/events',[EventController::class,'store']);
    Route::post('/donations',[DonationController::class,'store']);
    Route::get('/donations',[DonationController::class,'index']);
    Route::post('/blood-requests',[BloodRequestController::class,'store']);
    Route::get('/blood-requests',[BloodRequestController::class,'index']);
    Route::get('/contacts',[ContactController::class,'index']);
});

// Admin
Route::middleware(['auth:sanctum','role:admin'])->prefix('admin')->group(function(){
    Route::get('/dashboard',[AdminController::class,'dashboard']);
    Route::get('/users',[AdminController::class,'users']);
    Route::put('/users/{id}/role',[AdminController::class,'updateUserRole']);

    Route::get('/donations',[AdminController::class,'donations']);
    Route::put('/donations/{id}',[AdminController::class,'updateDonation']);

    Route::get('/requests',[AdminController::class,'requests']);
    Route::put('/requests/{id}',[AdminController::class,'updateRequest']);

    Route::get('/blogs',[AdminController::class,'blogs']);
    Route::put('/blogs/{id}/approve',[AdminController::class,'approveBlog']);
    Route::put('/blogs/{id}/reject',[AdminController::class,'rejectBlog']);

    Route::get('/events',[AdminController::class,'events']);
    Route::put('/events/{id}/approve',[AdminController::class,'approveEvent']);
    Route::put('/events/{id}/reject',[AdminController::class,'rejectEvent']);

    Route::get('/forms/{type}',[AdminController::class,'getForm']);
    Route::post('/forms/{type}',[AdminController::class,'saveForm']);

    Route::get('/settings',[AdminController::class,'settings']);
    Route::post('/settings/{key}',[AdminController::class,'updateSetting']);

    Route::get('/certificates/{donorId}',[AdminController::class,'certificate']);

    Route::get('/leaderboard',[AdminController::class,'leaderboard']);
    Route::get('/analytics',[AdminController::class,'analytics']);

    Route::get('/hospitals',[HospitalController::class,'index']);
});