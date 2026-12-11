<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return view('welcome');
});


Route::view('/', 'landing.home')->name('home');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

Route::get('/employees/by-id', [EmployeeController::class, 'byId'])
    ->name('employees.byId');

Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])
    ->name('employees.byLastName');

Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])
    ->name('employees.starts');

Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])
    ->name('employees.born');


Route::get('/students/by-id',
[StudentConrtroller::class, 'byId'])
    ->name('students.by-id');
    
Route::get('/students/by-lastname',
[StudentConrtroller::class, 'byLastName'])
    ->name('students.by-lastname');

    Route::get('/students/filter-letter',
[StudentConrtroller::class, 'startsWith'])
    ->name('students.filter-letter');

    Route::get('/students/filter-lastnames ',
[StudentConrtroller::class, 'inLastNames'])
    ->name('students.filter-lastnames');