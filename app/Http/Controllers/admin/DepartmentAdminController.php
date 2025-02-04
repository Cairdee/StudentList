<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentAdminController extends Controller
{
    public function index()
{
    $departments = Department::all();
    return view('admin.departments-admin', [
        'title' => 'Departments Management',
        'departments' => $departments
    ]);
}

public function create()
{
    return view('create-departments', [  // ubah path view
        'title' => 'Add Department'
    ]);
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'desc' => 'required'
        ]);

        Department::create($request->all());
        return redirect('admin/departments')->with('success', 'Department added successfully');
    }

    public function edit($id)
    {
        $department = Department::findOrFail($id);
        return view('editdepartments', [
            'title' => 'Edit Department',
            'department' => $department
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'desc' => 'required'
        ]);

        $department = Department::findOrFail($id);
        $department->update($request->all());
        return redirect('admin/departments')->with('success', 'Department updated successfully');
    }

    public function destroy($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();
        return redirect('admin/departments')->with('success', 'Department deleted successfully');
    }
}
