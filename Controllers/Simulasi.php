<?php

namespace App\Controllers;

class Simulasi extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Simulasi Pinjaman'
        ];
        return view('simulasi/index', $data);
    }
}