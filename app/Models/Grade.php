<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name', // Pastikan ini sesuai dengan kolom di database
        'grade_value',   // Pastikan ini sesuai dengan kolom di database
        'department_id'  // Pastikan ini ada jika Anda ingin mengaitkan dengan department
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'grade_id');
    }

    public function departments() // Ubah ini menjadi hasMany
    {
        return $this->hasMany(Department::class, 'grade_id'); // Pastikan ini sesuai dengan kolom di tabel departments
    }

    public function department() // Tambahkan relasi ini
    {
        return $this->belongsTo(Department::class, 'department_id'); // Pastikan ini sesuai dengan kolom di tabel grades
    }
}
