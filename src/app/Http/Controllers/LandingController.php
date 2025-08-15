<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function index()
    {
        if (Auth::guard('pemilik')->check()) {
            // pemilik login → redirect ke home (atau dashboard pemilik)
            return redirect()->route('home');
        }

        if (!Auth::guard('akun')->check()) {
            // bukan pemilik, bukan akun → redirect ke login
            return redirect()->route('akun.login');
        }

        $units = Unit::with(['kamars'])->get(); // ambil unit + kamar
        return view('auth.platform-penyewa', compact('units'));
    }

    public function showUnit(Unit $unit)
    {
        if (Auth::guard('pemilik')->check()) {
            // pemilik login → redirect ke home (atau dashboard pemilik)
            return redirect()->route('home');
        }

        if (!Auth::guard('akun')->check()) {
            // bukan pemilik, bukan akun → redirect ke login
            return redirect()->route('akun.login');
        }

        $unit->load('kamars'); // ambil kamar yang terkait
        return view('auth.platform-detail', compact('unit'));
    }

    public function myUnits()
    {
        if (Auth::guard('pemilik')->check()) {
            // pemilik login → redirect ke home (atau dashboard pemilik)
            return redirect()->route('home');
        }

        if (!Auth::guard('akun')->check()) {
            // bukan pemilik, bukan akun → redirect ke login
            return redirect()->route('akun.login');
        }

        $akunId = Auth::guard('akun')->id();

        // Ambil penghuni milik akun ini + relasi kamar & unit
        $penghuniList = \App\Models\Penghuni::with(['kamar', 'unit'])
            ->where('akun_id', $akunId)
            ->get();

        return view('auth.platform-my-units', compact('penghuniList'));
    }
}
