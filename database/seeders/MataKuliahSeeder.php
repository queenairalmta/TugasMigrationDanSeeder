<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('matakuliah')->insert([
            [
                'kode_matakuliah' => 'IF202403', 
                'nama_matakuliah' => 'Basis Data', 
                'sks' => 3, 
                'created_at' => now(), 
                'updated_at' => now()
            ],
            [
                'kode_matakuliah' => 'IF202404', 
                'nama_matakuliah' => 'Pemrograman Web', 
                'sks' => 3, 
                'created_at' => now(), 
                'updated_at' => now()
            ]
        ]);
    }
}
