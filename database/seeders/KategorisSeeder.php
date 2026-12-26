<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategorisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $timestamp = now();

        DB::table('kategoris')->insert([
            [
                'kategori' => 'Roti',
                'keterangan' => 'Roti Kemasan',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'kategori' => 'Minuman',
                'keterangan' => 'Minuman Kemasan & Botol',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'kategori' => 'Snack',
                'keterangan' => 'Makanan Ringan & Camilan',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);
    }
}
