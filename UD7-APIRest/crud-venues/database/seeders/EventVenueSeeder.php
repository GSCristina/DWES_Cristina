<?php

namespace Database\Seeders;

use App\Models\EventVenue;
use Illuminate\Database\Seeder;

class EventVenueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EventVenue::factory()->count(5)->create();
    }
}
