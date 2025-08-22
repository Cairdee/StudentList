<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Department;

class StudentAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('search');
        $students = Student::with('grade.department')
            ->when($query, function ($queryBuilder) use ($query) {
                return $queryBuilder->where('name', 'LIKE', "%{$query}%")
                                     ->orWhereHas('grade', function($q) use ($query) {
                                         $q->where('name', 'LIKE', "%{$query}%");
                                     })
                                     ->orWhere('address', 'LIKE', "%{$query}%");
            })
            ->paginate(50);

        return view('admin.students-admin', [
            'title' => 'Student Management',
            'students' => $students
        ]);
    }

    public function create()
    {
        return view('create-students', [
            'title' => 'Add Student',
            'grades' => Grade::all(),
            'departments' => Department::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students',
            'grade_id' => 'required',
            'department_id' => 'required',
            'address' => 'required'
        ]);

        Student::create($request->all());

        return redirect()->route('admin.students-admin.index')->with('success', 'Student added successfully');
    }

    public function edit($id)
    {
        return view('editstudents', [ // 🔹 Perbaikan nama view di sini
            'title' => 'Edit Student',
            'students' => Student::findOrFail($id),
            'grades' => Grade::all(),
            'departments' => Department::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'grade_id' => 'required',
            'department_id' => 'required',
            'address' => 'required'
        ]);

        $students = Student::findOrFail($id);
        $students->update($request->all());

        return redirect()->route('admin.students-admin.index')->with('success', 'Student updated successfully');
    }

    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        return redirect()->route('admin.students-admin.index')->with('success', 'Student deleted successfully');
    }

    public function getDepartmentsByGrade($gradeId)
    {
        return response()->json(Department::where('grade_id', $gradeId)->get());
    }
}
