<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supervisor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'organization_id',
        'position',
        'department',
        'phone',
        'status'
    ];

    // supervisor belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // supervisor belongs to organization
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    } 

    public function placements()
    {
        return $this->hasMany(Placement::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }
}
