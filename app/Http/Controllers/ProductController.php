<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk dengan filter pencarian dan pagination (Materi 11).
     */
    public function index(Request $request): View
    {
        $namaMenu = 'Daftar Produk';
        $search = $request->input('search');

        $query = DB::table('products')
            ->join('kategoris', 'products.id_kategori', '=', 'kategoris.id')
            ->leftJoin('mereks', 'products.id_merek', '=', 'mereks.id')
            ->select(
                'products.*',
                'kategoris.kategori as kategori',
                'mereks.merek as merek'
            );

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('products.nama', 'like', "%{$search}%")
                    ->orWhere('kategoris.kategori', 'like', "%{$search}%")
                    ->orWhere('mereks.merek', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(3)->withQueryString();
        $jumlah = $products->total();

        return view('product.index', compact('namaMenu', 'products', 'jumlah', 'search'));
    }

    /**
     * Menampilkan detail produk tertentu (Challenge 1 Slide 36).
     */
    public function show(int $id): View
    {
        $namaMenu = 'Detail Produk';

        $product = DB::table('products')
            ->join('kategoris', 'products.id_kategori', '=', 'kategoris.id')
            ->leftJoin('mereks', 'products.id_merek', '=', 'mereks.id')
            ->select(
                'products.*',
                'kategoris.kategori as kategori',
                'mereks.merek as merek'
            )
            ->where('products.id', $id)
            ->first();

        abort_if(! $product, 404);

        return view('product.show', compact('namaMenu', 'product'));
    }

    /**
     * Menyimpan data produk baru menggunakan DB::insert().
     */
    public function store()
    {
        DB::table('products')->insert([
            'nama' => 'Roti Kopi',
            'id_kategori' => 1,
            'id_merek' => 1,
            'qty' => 2,
            'harga_beli' => 10000,
            'harga_jual' => 15000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        echo 'Data berhasil disimpan';
    }

    /**
     * Mengubah data produk menggunakan DB::update().
     */
    public function update()
    {
        DB::table('products')
            ->where('id', 1)
            ->update([
                'harga_beli' => 14000,
                'harga_jual' => 20000,
                'updated_at' => now(),
            ]);

        echo 'Data berhasil dirubah';
    }

    /**
     * Menghapus data produk menggunakan DB::delete().
     */
    public function destroy()
    {
        DB::table('products')
            ->where('id', 1)
            ->delete();

        echo 'Data berhasil dirubah';
    }
}
