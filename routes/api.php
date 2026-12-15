<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EmployeeController;

// Route::get('customers', function () {
//     echo 'Welcome to customers page!!!';
// });

// Route::get('customers/{id}', function ($id) {
//     echo "Welcome customer $id!!!";
// });

// Route::get('employees', function () {
    // return EmployeeController::class;
    // return 'Employees Page';
// });


// Route::get('employees', 'App\Http\Controllers\EmployeeController@index');
// Route::get('employees', ['App\Http\Controllers\EmployeeController', 'index']);
Route::get('employees', [EmployeeController::class, 'index']);
Route::get('employees/{id}', [EmployeeController::class, 'show']);
Route::post('employees', [EmployeeController::class, 'store']);



// users - books - authors
