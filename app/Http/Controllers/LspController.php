<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skema;
use App\Models\Pengumuman;

class LspController extends Controller
{
   public function index() {
    $skema = \App\Models\Skema::all();
    $pengumuman = \App\Models\Pengumuman::latest()->get();

    return view('pages.home', compact('skema', 'pengumuman'));
}


    public function profil() {
        return view('pages.profil');
    }

    public function struktur() {
        return view('pages.struktur');
    }

    public function skema() {
        return view('pages.skema');
    }

    public function jadwal() {
        return view('pages.jadwal');
    }

    public function pengumuman() {
        return view('pages.pengumuman');
    }
}