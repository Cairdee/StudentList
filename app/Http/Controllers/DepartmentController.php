<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        return view('departments', [
            'title' => "Departments",
            'departments' => Department::with('students')->get()
        ]);
    }

    public function departments()
    {
        return view('departments', [
            'title' => "Departments",
            'departments' => Department::with('students')->get()
        ]);
    }

    public function create()
    {
        return view('departments.create')->with('title', 'Create Department');
    }

    public function edit($id)
    {
        $department = Department::findOrFail($id);
        return view('departments.edit', compact('department'))->with('title', 'Edit Department');
    }
}
