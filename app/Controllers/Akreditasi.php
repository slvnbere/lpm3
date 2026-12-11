<?php

namespace App\Controllers;

class Akreditasi extends BaseController
{
    public function apt(): string
    {
        $data = [
            'title' => 'Akreditasi Perguruan Tinggi (APT) - LPM STBA JIA'
        ];
        return view('akreditasi/apt', $data);
    }

    public function inggris(): string
    {
        $data = [
            'title' => 'Akreditasi APS Sastra Inggris - LPM STBA JIA'
        ];
        return view('akreditasi/aps_inggris', $data);
    }

    public function jepang(): string
    {
        $data = [
            'title' => 'Akreditasi APS Sastra Jepang - LPM STBA JIA'
        ];
        return view('akreditasi/aps_jepang', $data);
    }
}