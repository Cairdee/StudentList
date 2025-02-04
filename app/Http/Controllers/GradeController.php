<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grade;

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
}
