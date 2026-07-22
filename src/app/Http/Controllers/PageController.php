<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $nama = 'Mahasiswa Semester 4';
        return view('home', compact('nama'));
    }

    public function about()
    {
        return view('about');
    }
}
