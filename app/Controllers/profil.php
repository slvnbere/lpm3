<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Profil & Sambutan - LPM STBA JIA'
        ];
        return view('profil', $data);
    }

    public function struktur(): string
    {
        $data = [
            'title' => 'Struktur Organisasi & SDM - LPM STBA JIA'
        ];
        return view('struktur', $data);
    }
}