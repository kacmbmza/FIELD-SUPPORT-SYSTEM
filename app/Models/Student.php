<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'college_id',
        'department_id',
        'programme_id',
        'academic_year_id',
        'registration_number',
        'year_of_study',
        'status'
    ];

    // student belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function placements()
    {
        return $this->hasMany(Placement::class);
    }

    public function fieldApplications()
    {
        return $this->hasMany(FieldApplication::class);
    }

    public function logbooks()
    {
        return $this->hasMany(Logbook::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }
}
