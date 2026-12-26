<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MereksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $timestamp = now();

        DB::table('mereks')->insert([
            [
                'id' => 1,
                'merek' => 'Sari Roti',
                'keterangan' => 'Produsen roti ternama',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'id' => 2,
                'merek' => 'Aice',
                'keterangan' => 'Merek es krim dan cemilan',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'id' => 3,
                'merek' => 'Indofood',
                'keterangan' => 'Produsen makanan dan minuman',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);
    }
}
