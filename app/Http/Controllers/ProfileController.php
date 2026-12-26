<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil data diri mahasiswa.
     */
    public function index(): View
    {
        $namaMenu = 'Profil Saya';

        $profile = [
            'nama' => 'I Wayan Winanda',
            'nim' => '2501010182',
            'jurusan' => 'IF - MDA',
            'fakultas' => 'Teknologi dan Informatika',
            'kelas' => 'G',
            'semester' => 'Semester 3',
            'email' => 'winandabekul150@gmail.com',
            'alamat' => 'Jl. Siulan No. 52 Br. Bekul Denpasar',
            'bio' => 'Halo! Saya mahasiswa Teknik Informatika yang memiliki minat di bidang Web Development. 
            Saat ini saya aktif merancangan antarmuka yang bersih dan responsif. Senang mempelajari hal-hal 
            baru dan berkomitmen untuk terus berkembang menciptakan solusi digital yang bermanfaat.',
            'keahlian' => [
                'HTML, CSS, Javascript',
                'Tailwind CSS',
                'PHP',
                'Laravel',
                'MySQL',
                'Git & GitHub',
            ],
        ];

        return view('Profile', [
            'namaMenu' => $namaMenu,
            'profile' => $profile,
        ]);
    }
}
