<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        Region::insert([
            ['name' => 'Mwanza', 'code' => 'MWZ'],
            ['name' => 'Dar es Salaam', 'code' => 'DSM'],
            ['name' => 'Arusha', 'code' => 'ARU'],
            ['name' => 'Kilimanjaro', 'code' => 'KLM'],
            ['name' => 'Dodoma', 'code' => 'DOD'],
        ]);
    }
}