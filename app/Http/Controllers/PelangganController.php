<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public $pelanggan = [
        ['nama' => 'Budi', 'nim' => 101001],
        ['nama' => 'Ani', 'nim' => 101002],
        ['nama' => 'Citra', 'nim' => 101003]
    ];

    public function index(Request $request)
    {
        $pelanggan = $this->pelanggan;
        foreach ($pelanggan as $key => $p) {
            if ($p['nim'] != $request->nim) {
                unset($pelanggan[$key]);
            }
        }
        echo "</pre>";
        print_r($pelanggan);
    }

    public function show($id)
    {
        $pelanggan = $this->pelanggan[$id];
        return view("pelanggan.profile", ['nama' => $pelanggan['nama'], 'nim' => $pelanggan['nim']]);
    }

    public function profile()
    {
        $nama = "Budi Hartawan";
        $nim = 101001;

        return view("pelanggan.profile", compact('nama', 'nim'));
    }
}
