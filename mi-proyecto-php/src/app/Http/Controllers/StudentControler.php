<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentControler extends Controller
{
    public function byId()
    {
        $students = Student::orderBy('stu_id')->get();
        return view('students.index', compact('students'));
    }   

    public function byLastName()
    {
        $students = Student::orderBy('stu_lastname')
            ->orderBy('stu_firstname')->get();
        return view('students.index', compact('students'));
    }

    public function startsWith()
    {
        $students = Student::where('stu_lastname', 'like', 'M%')
            ->orderBy('stu_lastname')
            ->orderBy('stu_firstname')->get();
        return view('students.index', compact('students'));
    }
    
    public function inLastNames()
    {
        $students = Student::where('stu_lastname', ['Gil', 'Molina', 'Ortega'])
            ->orderBy('stu_lastname')
            ->orderBy('stu_firstname')->get();
        return view('students.index', compact('students'));
    }
}
