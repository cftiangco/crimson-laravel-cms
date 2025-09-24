<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BookingStatus;
class BookingStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BookingStatus::firstOrCreate(['description' => 'Confirmed']);
        BookingStatus::firstOrCreate(['description' => 'Cancelled']);
        BookingStatus::firstOrCreate(['description' => 'Closed']);
        BookingStatus::firstOrCreate(['description' => 'Pending']);
        BookingStatus::firstOrCreate(['description' => 'Waiting For Confirmation']);
    }
}
