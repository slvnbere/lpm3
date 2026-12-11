<?php

namespace App\Controllers;

class Peningkatan extends BaseController
{
    public function index(): string
    {
        $data = ['title' => 'Peningkatan Standar SPMI - LPM STBA JIA'];
        return view('peningkatan/index', $data);
    }
}