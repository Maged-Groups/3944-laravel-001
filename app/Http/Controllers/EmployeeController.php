<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        return 'Welcome to All Employees Page...';
    }

    function show(int $id)
    {
        return "Show Employee $id";
    }

    function store(Request $request)
    {
        dd($request);
        // die('You are not....');
        echo '123';
    }

    function update(Request $request)
    {
        return $request;
    }

    function destroy(int $id)
    {
        return "Deleting Employee $id ...";
    }
}
