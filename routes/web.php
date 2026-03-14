<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RescueController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RescuerController;
Route::get('/login',[AuthController::class,'showLogin']);
Route::post('/login',[AuthController::class,'login']);

Route::get('/register',[AuthController::class,'showRegister']);
Route::post('/register',[AuthController::class,'register']);

Route::get('/logout',[AuthController::class,'logout']);
//Route::get('/dashboard',function(){return view('dashboard');})->middleware('auth');
Route::get('/dashboard', [DashboardController::class,'citizenDashboard'])
->middleware('auth');
Route::get('/rescuer/dashboard', [DashboardController::class,'rescuerDashboard'])
->middleware('auth');
Route::get('/admin/dashboard',[DashboardController::class,'adminDashboard'])
->middleware('auth');
Route::get('/rescue/create',[RescueController::class,'create']);

Route::post('/rescue/store',[RescueController::class,'store']);
Route::get('/admin/rescue',[AdminController::class,'rescueRequests']);

Route::post('/admin/rescue/{id}/approve',[AdminController::class,'approve']);
Route::get('/rescuer/dashboard',[RescuerController::class,'dashboard']);
Route::post('/rescuer/accept/{id}', [RescuerController::class,'acceptMission']);
Route::get('/rescuer/rescue-map-data',[RescuerController::class,'getApprovedRescues']);
Route::get('/rescuer/rescue-list',[RescuerController::class,'rescueList']);
Route::get('/rescuer/missions',[RescuerController::class,'missions']);
Route::post('/rescuer/complete/{id}',[RescuerController::class,'completeMission']);
Route::get('/rescuer/dashboard',[RescuerController::class,'rescuedashboard']);
Route::post('/user/save-location',[UserController::class,'saveLocation']);
Route::get('/rescuer/my-map-data',[RescuerController::class,'myMapData']);
Route::post('/user/update-location',[UserController::class,'updateLocation']);
Route::get('/admin/danger-map',[AdminController::class,'dangerMap']);
Route::get('/user/location-map', function () {
    return view('user.location_map');
});
Route::post('/admin/save-danger-zone',[AdminController::class,'saveDangerZone']);
Route::get('/user/check-danger',[UserController::class,'checkDanger']);
Route::get('/admin/citizens',[AdminController::class,'citizens']);
Route::get('/rescuer/navigation/{id}', [RescuerController::class,'navigation']);
Route::delete('/admin/citizens/{id}',[AdminController::class,'deleteCitizen']);