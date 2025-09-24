<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TypeStatus;

class TypeStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TypeStatus::firstOrCreate(['description' => 'Active']);
        TypeStatus::firstOrCreate(['description' => 'Inactive']);
    }
}
