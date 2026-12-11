<?php

namespace App\Controllers;

class Evaluasi extends BaseController
{
    public function pemantauan(): string
    {
        $data = ['title' => 'Hasil Monev Tridharma - LPM STBA JIA'];
        return view('evaluasi/pemantauan', $data);
    }

    public function ami(): string
    {
        $data = ['title' => 'Audit Mutu Internal (AMI) - LPM STBA JIA'];
        return view('evaluasi/ami', $data);
    }

    public function evaluasiDiri(): string
    {
        $data = ['title' => 'Evaluasi Diri - LPM STBA JIA'];
        return view('evaluasi/evaluasi_diri', $data);
    }

    public function led(): string
    {
        $data = ['title' => 'Laporan Evaluasi Diri & Asesmen - LPM STBA JIA'];
        return view('evaluasi/led', $data);
    }
}