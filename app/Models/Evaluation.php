<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'placement_id',
        'supervisor_id',
        'attendance_score',
        'punctuality_score',
        'performance_score',
        'communication_score',
        'total_score',
        'comments',
        'result'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function placement()
    {
        return $this->belongsTo(Placement::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(Supervisor::class);
    }
}
