<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KategoriController extends Controller
{
    /**
     * Menampilkan semua kategori menggunakan Kategori::all() (Slide 23).
     */
    public function index(): View
    {
        $kategoris = Kategori::all();

        return view('kategori.index', compact('kategoris'));
    }

    /**
     * Menambah kategori baru menggunakan Eloquent ORM & Mass Assignment.
     */
    public function store(): RedirectResponse
    {
        // Menambah data dengan Eloquent ORM save()
        $kategori = new Kategori;
        $kategori->kategori = 'Alat Dapur';
        $kategori->keterangan = 'Alat untuk memasak';
        $kategori->save();

        // Menambah data dengan Eloquent ORM Mass Assignment create()
        Kategori::create([
            'kategori' => 'Bahan Bangunan',
            'keterangan' => 'Bahan untuk membangun rumah',
        ]);

        return redirect(url('/kategori'));
    }

    /**
     * Memperbarui kategori berdasarkan ID menggunakan Kategori::find().
     */
    public function update(int $id): RedirectResponse
    {
        $kategori = Kategori::find($id);

        if ($kategori) {
            $kategori->keterangan = 'Peralatan masak mama';
            $kategori->save();
        }

        return redirect(url('/kategori'));
    }

    /**
     * Menghapus kategori berdasarkan ID menggunakan delete().
     */
    public function destroy(int $id): RedirectResponse
    {
        $kategori = Kategori::find($id);

        if ($kategori) {
            $kategori->delete();
        }

        return redirect(url('/kategori'));
    }

    /**
     * Menampilkan produk-produk dalam kategori tertentu menggunakan relasi.
     */
    public function show(int $id): View
    {
        $kategori = Kategori::with('products')->findOrFail($id);

        return view('kategori.show', compact('kategori'));
    }
}
