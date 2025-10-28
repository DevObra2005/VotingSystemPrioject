<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('students')->insert([
            'lrn' => '1234567890',
            'name' => 'Mark Joemarie Obra',
            'password' => Hash::make('obra1234'),
            'grade' => '10',
            'section' => 'Orata',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
