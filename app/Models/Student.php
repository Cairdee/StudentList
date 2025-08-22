<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB; // Tambahkan ini

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'grade_id',
        'department_id',
        'email',
        'address'
    ];

    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public static function getGradeWithDepartment()
    {
        return DB::table('grades') // Perbaikan nama tabel
            ->select(
                'grades.id',
                'grades.name as grade_name',
                'departments.name as department_name' // Perbaikan nama tabel
            )
            ->join('departments', 'grades.department_id', '=', 'departments.id') // Perbaikan nama kolom
            ->orderBy('grades.name', 'asc')
            ->get(); // Pastikan query dijalankan
    }
}
