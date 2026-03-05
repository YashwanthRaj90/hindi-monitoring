<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DesignationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('designations')->insert([
            [
                'designation_code' => 'SCI',
                'designation_name' => 'Scientist',
                'group_type' => 'A'
            ],
            [
                'designation_code' => 'TO',
                'designation_name' => 'Technical Officer',
                'group_type' => 'B'
            ],
            [
                'designation_code' => 'ASST',
                'designation_name' => 'Assistant',
                'group_type' => 'C'
            ],
            [
                'designation_code' => 'MTS',
                'designation_name' => 'Multi Task Staff',
                'group_type' => 'D'
            ]
        ]);
    }
}