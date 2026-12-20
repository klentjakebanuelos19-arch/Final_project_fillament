<?php

namespace Database\Seeders;

use App\Models\BirthdayGroup;
use Illuminate\Database\Seeder;

class BirthdayGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Family', 'Friends', 'Coworkers'] as $name) {
            BirthdayGroup::firstOrCreate(['name' => $name]);
        }
    }
}
