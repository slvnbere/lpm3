<?php

namespace App\Controllers;

class Pengendalian extends BaseController
{
    public function index(): string
    {
        $data = ['title' => 'RTM & RTL - LPM STBA JIA'];
        return view('pengendalian/index', $data);
    }
}