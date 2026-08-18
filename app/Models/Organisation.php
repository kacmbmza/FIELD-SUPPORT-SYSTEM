<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Organisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'email',
        'phone',
        'address',
        'region_id',
        'district_id',
        'status'
    ];

    // location relationships
    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    // supervisors in this organization
    public function supervisors()
    {
        return $this->hasMany(Supervisor::class);
    }

    public function placements()
    {
        return $this->hasMany(Placement::class);
    }

    public function fieldApplications()
    {
        return $this->hasMany(FieldApplication::class);
    }

    public function organizationType()
    {
        return $this->belongsTo(OrganizationType::class);
    }
}
