<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade_value',
        'department_id' // Pastikan kolom ini ada di tabel
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'grade_id');
    }

    public function department(): BelongsTo // Ubah dari HasMany ke BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}

