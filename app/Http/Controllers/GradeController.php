<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grade;
use App\Models\Department;

class GradeController extends Controller
{
    public function index()
    {
        return view('grades', [
            'title' => "Grades",
            'grades' => Grade::with('students')->get()
        ]);
    }

    public function grades()
    {
        return view('grades', [
            'title' => "Grades",
            'grades' => Grade::with('students')->get()
        ]);
    }

    public function create()
    {
        $departments = Department::all();
        return view('grades.create', compact('departments'))->with('title', 'Create Grade');
    }

    public function edit($id)
    {
        $grade = Grade::findOrFail($id);
        $departments = Department::all();
        return view('grades.edit', compact('grade', 'departments'))->with('title', 'Edit Grade');
    }
}
