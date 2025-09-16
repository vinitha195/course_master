<?php

use Illuminate\Support\Facades\Route;
use App\http\Controllers\studentController;
use App\http\Controllers\courseController;
use App\http\Controllers\courseregController;


// Route::get('/', function () {
//     return view('register');
// });




Route::get('/',[studentController::class,'index']);
Route::post('/insertdata',[studentcontroller::class,'save']);

Route::get('/coursemaster',function(){
    return view('courseMaster');
});
Route::get('/courseregister',function(){
    return view('courseRegister');
});
Route::post('/insertcourse',[coursecontroller::class,'save']);


Route::get('/getstudentname/{roll}', [courseregController::class, 'getStudentName']);
// Save course registration
Route::post('/register-course', [courseregController::class, 'save']);


Route::get('/courseregister', [courseregController::class, 'getcoursename']);


