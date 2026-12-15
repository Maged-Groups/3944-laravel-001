<?php

namespace App\Http\Controllers;

class EmployeeController extends Controller {
    public function index () {
        return 'Welcome to All Employees Page...';
    }

    function show (int $id) {
        return "Show Employee $id";
    }

    function store () {
        return "Storing sent employee data...";
    }
    
}