<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

   protected $fillable = [
        'name',
        'desc',
        'grade_id'  // Tambahkan grade_id ke fillable
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }
}
