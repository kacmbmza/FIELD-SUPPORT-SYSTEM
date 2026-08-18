<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrganizationType;

class OrganizationTypeSeeder extends Seeder
{
    public function run(): void
    {
        OrganizationType::insert([
            ['name' => 'Hospital', 'description' => 'Medical institutions'],
            ['name' => 'School', 'description' => 'Educational institutions'],
            ['name' => 'Company', 'description' => 'Private companies'],
            ['name' => 'NGO', 'description' => 'Non-government organizations'],
            ['name' => 'Government Office', 'description' => 'Public sector offices'],
        ]);
    }
}