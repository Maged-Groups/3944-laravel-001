<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;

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

// employees
// Route::get('employees', [EmployeeController::class, 'index']);
// Route::get('employees/{id}', [EmployeeController::class, 'show']);
// Route::post('employees', [EmployeeController::class, 'store']);
// Route::put('employees', [EmployeeController::class, 'update']);
// Route::delete('employees/{id}', [EmployeeController::class, 'destroy']);


// Products
// Route::resource('products', ProductController::class); // 7 routes
// Route::apiResource('products', ProductController::class); // 5 routes

Route::apiResources([
    'products' => ProductController::class,
    'employees' => EmployeeController::class,
    'orders' => OrderController::class,
]);


// users - books - authors


