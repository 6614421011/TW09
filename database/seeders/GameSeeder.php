<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('phone')->insert([
            [
                'mbp_model'   => 'Galaxy S23 Ulta',
                'mbp_cpu'    => 'Snapdragon 8',
                'mbp_ram'   => 8,
                'mbp_os' => 'Android 13',
                'mbp_brd_id'  => 1,
            ],
            [
                'mbp_model'   => 'iPhone 14',
                'mbp_cpu'    => 'A16 Bionic',
                'mbp_ram'   => 8,
                'mbp_os' => 'IOS 16',
                'mbp_brd_id'  => 2,
            ],
            [
                'mbp_model'   => '13 Pro',
                'mbp_cpu'    => 'Snapdragon 8',
                'mbp_ram'   => 8,
                'mbp_os' => 'Android 13',
                'mbp_brd_id'  => 3,
            ],
        ]);
        //
    }
}
