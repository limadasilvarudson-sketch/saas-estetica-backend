<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{ServiceController,ProfessionalController,AppointmentController};

Route::post('/auth/login', function(){}); // (implementar depois, Sanctum)

Route::middleware('auth:sanctum')->group(function(){
  Route::get('/services',[ServiceController::class,'index']);
  Route::post('/services',[ServiceController::class,'store']);
  Route::patch('/services/{service}',[ServiceController::class,'update']);
  Route::delete('/services/{service}',[ServiceController::class,'destroy']);

  Route::get('/professionals',[ProfessionalController::class,'index']);
  Route::post('/professionals',[ProfessionalController::class,'store']);
  Route::patch('/professionals/{professional}',[ProfessionalController::class,'update']);
  Route::delete('/professionals/{professional}',[ProfessionalController::class,'destroy']);

  Route::post('/appointments',[AppointmentController::class,'store']);
  Route::patch('/appointments/{appointment}/cancel',[AppointmentController::class,'cancel']);
  Route::get('/professionals/{professional}/slots',[AppointmentController::class,'slots']);
});
