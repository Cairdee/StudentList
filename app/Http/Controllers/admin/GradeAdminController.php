<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Grade;
use App\Models\Department; // Impor model Department

class GradeAdminController extends Controller
{
    public function index()
{
    $grades = Grade::with('department')->get(); // Ambil semua data dari tabel grades beserta relasi department
    $title = 'Grades Management'; // Definisikan title
    return view('admin.grades-admin', compact('grades', 'title')); // Kirim data ke view
}
public function create()
{
    $departments = Department::all(); // Ambil semua data departemen
    $title = 'Create Grade'; // Definisikan title
    return view('create-grades', compact('departments', 'title')); // Kirim data ke view
}

public function store(Request $request)
{
    $request->validate([
        'student_name' => 'required|string|max:255',
        'department_id' => 'required|exists:departments,id', // Pastikan department_id valid
    ]);

    $grade = new Grade();
    $grade->student_name = $request->student_name;
    $grade->department_id = $request->department_id;
    $grade->save();

    return redirect()->route('grades.index')->with('success', 'Grade added successfully.');
}

public function edit($id)
{
    $grade = Grade::findOrFail($id);
    $departments = Department::all(); // Ambil semua data departemen
    $title = 'Edit Grade'; // Definisikan title
    return view('editgrades', compact('grade', 'departments', 'title')); // Kirim data ke view
}

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $grade = Grade::findOrFail($id);
        $grade->update($request->all());
        return redirect('admin/grades')->with('success', 'Grade updated successfully');
    }

    public function destroy($id)
    {
        $grade = Grade::findOrFail($id);
        $grade->delete();
        return redirect('admin/grades')->with('success', 'Grade deleted successfully');
    }
}
