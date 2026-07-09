<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::latest()->get();

        return view('lapangans.index', compact('lapangans'));
    }
}