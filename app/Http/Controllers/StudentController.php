<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Department;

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

    public function create()
    {
        $grades = Grade::all();
        $departments = Department::all();
        return view('students.create', compact('grades', 'departments'))->with('title', 'Create Student');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $grades = Grade::all();
        $departments = Department::all();
        return view('students.edit', compact('student', 'grades', 'departments'))->with('title', 'Edit Student');
    }
}
