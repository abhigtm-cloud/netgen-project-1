<?php

namespace Database\Seeders;

use App\Models\project;
use Illuminate\Database\Seeder;

class projectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        project::factory()
            ->count(5)
            ->create();
    }
}
