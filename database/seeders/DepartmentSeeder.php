<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('departments')->insert([
    ['department_name' => 'Administration'],
    ['department_name' => 'Research'],
    ['department_name' => 'Technical'],
    ['department_name' => 'Finance']
]);
    }
}
