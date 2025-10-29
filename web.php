<?php

use App\Http\Controllers\EmployeesController;
use Illuminate\Support\Facades\Route;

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

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/',[EmployeesController::class,'index'])->name('employees.index');
Route::get('/create',[EmployeesController::class,'create'])->name('employees.create');
Route::post('/store',[EmployeesController::class,'store'])->name('employees.store');
Route::get('/{id}/edit',[EmployeesController::class,'edit'])->name('employees.edit');
Route::put('/{id}/update',[EmployeesController::class,'update'])->name('employees.update');
Route::delete('/{id}',[EmployeesController::class,'destroy'])->name('employees.destroy');