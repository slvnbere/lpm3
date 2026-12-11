<?php

namespace App\Controllers;

class Dampak extends BaseController
{
    public function pendidikan(): string
    {
        $data = [
            'title' => 'Dampak Pendidikan & Pengajaran - LPM STBA JIA'
        ];
        return view('dampak/pendidikan', $data);
    }

    public function penelitian(): string
    {
        $data = [
            'title' => 'Dampak Penelitian & Pengembangan - LPM STBA JIA'
        ];
        return view('dampak/penelitian', $data);
    }

    public function pkm(): string
    {
        $data = [
            'title' => 'Dampak Pengabdian kepada Masyarakat - LPM STBA JIA'
        ];
        return view('dampak/pkm', $data);
    }
}