<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class brandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('brand')->insert([
            ['brd_name' => "Samsung"],
            ['brd_name' => "Apple"],
            ['brd_name' => "Xiaomi"],
        ]); //
    }
}
