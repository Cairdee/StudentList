<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['grade', 'department'])->get();
        return view('students', [
            'title' => "Students",
            'students' => $students
        ]);
    }

    public function students()
    {
        $students = Student::with(['grade', 'department'])->get();
        return view('students', [
            'title' => "Students",
            'students' => $students
        ]);
    }
}
