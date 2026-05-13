<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('User',[ConsultasController::class,'User']);
Route::get('Category',[ConsultasController::class,'Category']);
Route::get('Post',[ConsultasController::class,'Post']);
Route::get('Profile',[ConsultasController::class,'Profile']);
Route::get('Role',[ConsultasController::class,'Role']);

