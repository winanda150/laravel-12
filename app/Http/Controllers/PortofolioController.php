<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PortofolioController extends Controller
{
    public function index()
    {
        $nama = 'I Wayan Winanda';
        $nim = '210204016';
        $skill = ['HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel', 'MySQL', 'Bootstrap', 'Tailwind', 'Git', 'GitHub'];
        $project = [
            ['nama' => 'pawiwahan theme 1', 'image' => 'https://github.com/winanda150/pawiwahan-theme-1/blob/main/assets/images/decorations/preview-banner.png?raw=true'],
            ['nama' => 'spotiwind music', 'image' => 'https://github.com/winanda150/spotiwind-music/blob/main/public/branding/Spotiwind%20Animation%20Logo.gif?raw=true'],
            ['nama' => 'aerostreet landing page', 'image' => 'https://github.com/winanda150/aerostreet-landing-page/blob/main/assets/images/previews/landing-page-preview.png?raw=true'],
        ];

        return view('Portofolio', compact('nama', 'nim', 'skill', 'project'));
    }
}
