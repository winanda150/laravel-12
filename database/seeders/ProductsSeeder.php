<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $timestamp = now();

        DB::table('products')->insert([
            [
                'nama' => 'Roti Sari',
                'id_kategori' => 1,
                'id_merek' => 1,
                'qty' => 10,
                'harga_beli' => 6000,
                'harga_jual' => 9000,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'nama' => 'Roti Cokelat',
                'id_kategori' => 1,
                'id_merek' => 1,
                'qty' => 15,
                'harga_beli' => 7000,
                'harga_jual' => 10000,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'nama' => 'Es Krim Mangga',
                'id_kategori' => 3,
                'id_merek' => 2,
                'qty' => 25,
                'harga_beli' => 3000,
                'harga_jual' => 5000,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'nama' => 'Teh Botol Segar',
                'id_kategori' => 2,
                'id_merek' => 3,
                'qty' => 40,
                'harga_beli' => 3500,
                'harga_jual' => 5000,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);
    }
}
