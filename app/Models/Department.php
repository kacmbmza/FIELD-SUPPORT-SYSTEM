<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'college_id',
        'name',
        'description'
    ];

    // Department belongs to college
    public function college()
    {
        return $this->belongsTo(College::class);
    }

    // Department has many programmes
    public function programmes()
    {
        return $this->hasMany(Programme::class);
    }
}
