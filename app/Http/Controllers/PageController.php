<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() { return view('home'); }
    public function profil() { return view('profil'); }
    public function infografis() { return view('infografis'); }
    public function berita() { return view('berita'); }
    public function bantuan() { return view('bantuan'); }
    public function panduan() { return view('panduan'); }
    public function aksesibilitas() { return view('aksesibilitas'); }

    public function tutorial($step) {
        return view('tutorial.step'.$step);
    }
}
