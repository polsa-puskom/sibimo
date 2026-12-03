<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FilePublik;

class LandingPageController extends Controller
{
    public function index()
    {
        $informasi = FilePublik::where('type', 'informasi')->latest()->first();
        $panduanTa = FilePublik::where('type', 'panduan_ta')->latest()->first();
        $panduanPkl = FilePublik::where('type', 'panduan_pkl')->latest()->first();
        $panduanGabungan = FilePublik::where('type', 'panduan')->latest()->first();

        return view('welcome', compact('informasi', 'panduanTa', 'panduanPkl', 'panduanGabungan'));
    }
}
