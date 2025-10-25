<?php
// database/seeders/BranchSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    public function run()
    {
        $branches = [
            ['name' => 'Sta. Rosa', 'location' => 'Sta. Rosa City'],
            ['name' => 'Brgy. Labas', 'location' => 'Brgy. Labas, Sta. Rosa City'],
            ['name' => 'San. Nicolas 2', 'location' => 'San Nicolas 2, Las Pinas City'],
        ];

        DB::table('branches')->insert($branches);
    }
}
