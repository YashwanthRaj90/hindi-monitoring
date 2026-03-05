<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KnowledgeLevelSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('knowledge_levels')->insert([
            ['level_code' => 'N', 'level_name' => 'None'],
            ['level_code' => 'B', 'level_name' => 'Basic'],
            ['level_code' => 'K', 'level_name' => 'Working Knowledge'],
            ['level_code' => 'P', 'level_name' => 'Proficiency']
        ]);
    }
}