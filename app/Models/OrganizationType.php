<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrganizationType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description'
    ];

    public function organizations()
    {
        return $this->hasMany(Organization::class);
    }
}