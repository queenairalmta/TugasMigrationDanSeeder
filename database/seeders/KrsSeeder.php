<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KrsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('krs')->insert([
            [
                'npm' => '5520124058',     
                'kode_matakuliah' => 'IF202403',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'npm' => '5520124059',
                'kode_matakuliah' => 'IF202404',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
