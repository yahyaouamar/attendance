<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('students')->insert([
            [
                'first_name' => 'Yahya',
                'last_name' => 'OUAMAR',
                'id' => 54915,
            ],
            [
                'first_name' => 'Zeki',
                'last_name' => 'OZKARA',
                'id' => 58143,
            ],
            [
                'first_name' => 'Ibrahim',
                'last_name' => 'TAHIRI',
                'id' => 54563,
            ],
        ]);
    }
}
