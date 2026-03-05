<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HindiCourseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hindi_courses')->insert([
            [
                'course_name' => '10th',
                'knowledge_level_id' => 1
            ],
            [
                'course_name' => '12th',
                'knowledge_level_id' => 3
            ],
            [
                'course_name' => 'Degree',
                'knowledge_level_id' => 4
            ],
            [
                'course_name' => 'M.A.',
                'knowledge_level_id' => 4
            ],
            [
                'course_name' => 'Prabodh',
                'knowledge_level_id' => 2
            ],
            [
                'course_name' => 'Praveen',
                'knowledge_level_id' => 2
            ],
            [
                'course_name' => 'Pragya',
                'knowledge_level_id' => 3
            ],
            [
                'course_name' => 'Parangat',
                'knowledge_level_id' => 4
            ]
        ]);
    }
}