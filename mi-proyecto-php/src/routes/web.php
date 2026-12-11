<?php

use Illuminate\Support\Facades\Route;
use App\Models\Employee;

Route::get('/', function () {
    return view('welcome');
});


Route::view('/', 'landing.home')->name('home');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

Route::get('/crear-empleado', function () {
    return Employee::firstOrCreate(
        ['emp_id' => 999999],
        [
        'emp_firstname' => 'Antonio',
        'emp_lastname' => 'Top',
        'emp_birth_date' => '1980-05-10',
        'emp_hire_date' => '2020-01-15',
        'salary' => 2500
        ]
    );
});