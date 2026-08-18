<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Logbook extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'placement_id',
        'log_date',
        'activity_title',
        'description',
        'challenges',
        'lessons_learned',
        'status'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function placement()
    {
        return $this->belongsTo(Placement::class);
    }
}
