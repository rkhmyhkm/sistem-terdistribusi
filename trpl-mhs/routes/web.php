<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentMod5Controller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('/student', [StudentController::class, 'index']);
Route::get('/student/create', function () {
    return view('create');
});

Route::post('/student/store', [StudentController::class, 'store']);

Route::get('/student5', [StudentMod5Controller::class, 'index']);
Route::post('/student5', [StudentMod5Controller::class, 'store']);
Route::get('/student5/{id}', [StudentMod5Controller::class, 'edit']);
Route::post('/student5/update/{id}', [StudentMod5Controller::class, 'update']);
Route::get('/student5/delete/{id}', [StudentMod5Controller::class, 'destroy']); 
Route::delete('/student5/delete/{id}', [StudentMod5Controller::class, 'destroy']);
Route::put('/student5/update/{id}', [StudentMod5Controller::class, 'update']);