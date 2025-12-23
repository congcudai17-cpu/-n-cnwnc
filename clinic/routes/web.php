<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthWebController,SiteController,AdminController,DoctorPanelController};

Route::get('/login',[AuthWebController::class,'showLogin'])->name('login');
Route::post('/login',[AuthWebController::class,'login']);
Route::post('/logout',[AuthWebController::class,'logout'])->middleware('auth');

Route::get('/',[SiteController::class,'home']);
Route::get('/doctors',[SiteController::class,'doctors']);
Route::get('/doctors/{id}',[SiteController::class,'showDoctor']);
Route::get('/doctors/{id}/slots',[SiteController::class,'slots']);
Route::post('/doctors/{id}/book',[SiteController::class,'book'])->middleware('auth');
Route::get('/me',[SiteController::class,'me'])->middleware('auth');

Route::get('/admin',[AdminController::class,'index'])->middleware('auth');
Route::post('/admin/appointments/{id}/status',[AdminController::class,'setStatus'])->middleware('auth');

Route::get('/doctor',[DoctorPanelController::class,'index'])->middleware('auth');
Route::post('/doctor/appointments/{id}/status',[DoctorPanelController::class,'setStatus'])->middleware('auth');
