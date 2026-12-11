<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class EmployeeController extends Controller
{
    public function byId()
    {
        $employees = Employee::orderBy('emp_id')->get();

        return view('employees.index', compact('employees'));
    }

    public function byLastName()
    {
        $employees = Employee::orderBy('emp_lastname')
            ->orderBy('emp_firstname')->get();

        return view('employees.index', compact('employees'));
    }

    public function lastNameStartsWith()
    {
        $employees = Employee::where('emp_lastname', 'like', 'A%')
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')->get();

        return view('employees.index', compact('employees'));
    }

    public function bornIn()
    {
        $employees = Employee::whereYear('emp_birth_date', 1990)
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')->get();

        return view('employees.index', compact('employees'));
    }
}