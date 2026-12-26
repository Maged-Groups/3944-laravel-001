<?php

use App\Http\Controllers\InitController;
use Illuminate\Support\Facades\Route;


Route::get('init/all', [InitController::class, 'all']);