<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DoctorStatus;

class DoctorStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DoctorStatus::firstOrCreate(['description' => 'Active']);
        DoctorStatus::firstOrCreate(['description' => 'Inactive']);
    }
}
