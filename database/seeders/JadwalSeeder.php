<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jadwal')->insert([
            [
                'kode_matakuliah' => 'IF202403',
                'nidn' => '2255443311',          
                'kelas' => 'A',
                'hari' => 'Rabu',
                'jam' => '08:00:00',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'kode_matakuliah' => 'IF202404', 
                'nidn' => '5522886644',          
                'kelas' => 'B',
                'hari' => 'Kamis',
                'jam' => '10:30:00',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
