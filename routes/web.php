<?php

use App\Models\employe;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeController;

Route::get('/', function () {
    return view('welcome', ['employe'=> employe::all()]);
})->name('home');

//if not hard coded  action="{{ route('store') }}"
Route::post('/store', [EmployeController::class, 'store'])->name('store');

//hard coded action="/store"
//Route::post('/store', [EmployeController::class, 'store']);

//update route
Route::get('/update/{id}', [EmployeController::class, 'update_form']);

Route::post('/update/{id}', [EmployeController::class, 'update'])->name('update');

Route::get('/delete/{id}', [EmployeController::class, 'delete'])->name('delete');