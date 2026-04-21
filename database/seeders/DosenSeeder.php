<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('dosen')->insert([
            [
                'nidn' => '2255443311', 
                'nama' => 'Dr. Romi Sanjaya', 
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'nidn' => '5522886644', 
                'nama' => 'Dewi Sartika, M.Kom.', 
                'created_at' => now(), 
                'updated_at' => now()
            ]
        ]);
    }
}
