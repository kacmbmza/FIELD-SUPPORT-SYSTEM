<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Placement extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'organization_id',
        'supervisor_id',
        'start_date',
        'end_date',
        'status',
        'remarks'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(Supervisor::class);
    }

    public function logbooks()
    {
        return $this->hasMany(Logbook::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function activate()
    {
        $this->status = 'active';
        $this->save();
    }
}
