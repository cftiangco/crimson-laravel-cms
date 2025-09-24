<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SpecializationStatus;

class SpecializationStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SpecializationStatus::firstOrCreate(['description' => 'Active']);
        SpecializationStatus::firstOrCreate(['description' => 'Inactive']);
    }
}
