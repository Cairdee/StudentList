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

    $title = 'Student Management'; // Definisikan title
    return view('admin.students-admin', compact('students', 'title')); // Kirim data ke view
}
public function create()
{
    $grades = Grade::all(); // Ambil semua data grade
    $departments = Department::all(); // Ambil semua data department
    return view('create-students', [
        'title' => 'Add Student',
        'grades' => $grades,
        'departments' => $departments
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
        return redirect('admin/students')->with('success', 'Student added successfully');
    }

    public function edit($id)
{
    $student = Student::findOrFail($id);
    $grades = Grade::all(); // Ambil semua data grade
    $departments = Department::all(); // Ambil semua data department

    return view('editstudents', [
        'title' => 'Edit Student',
        'student' => $student,
        'grades' => $grades,
        'departments' => $departments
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

        $student = Student::findOrFail($id);
        $student->update($request->all());

        return redirect('admin/students')->with('success', 'Student updated successfully');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return redirect('admin/students')->with('success', 'Student deleted successfully');
    }
}
