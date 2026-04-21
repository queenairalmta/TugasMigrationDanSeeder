<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mahasiswa')->insert([
            [
                'npm' => '5520124058',           
                'nidn' => '2255443311',          
                'nama' => 'Queenaira',   
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'npm' => '5520124059',           
                'nidn' => '5522886644',          
                'nama' => 'Dirgantara',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
