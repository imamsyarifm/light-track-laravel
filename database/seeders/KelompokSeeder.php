<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KelompokSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $data = [
            ['nama' => 'Single Arm'],
            ['nama' => 'Double Arm'],
            ['nama' => 'Single Arm Solarcell'],
            ['nama' => 'Double Arm Solarcell'],
        ];

        foreach ($data as $item) {
            \App\Models\Kelompok::create($item);
        }
    }
}
