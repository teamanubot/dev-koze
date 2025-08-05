<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Akun;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor' => 'required|string|max:50|unique:akuns,nomor',
            'agama' => 'required|string|max:50',
            'email' => 'required|email|unique:akuns,email',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'kontak_rekan' => 'required|string|max:20',
            'hubungan_rekan' => 'required|in:orangtua,teman,saudara,lainnya',
            'kendaraan' => 'required|in:punya,tidak punya',
            'plat_kendaraan' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'otp_input' => 'required|numeric',
        ]);

        $savedOtp = Session::get('otp_code');
        $otpExpired = Session::get('otp_expired');
        $otpUsed = Session::get('otp_used', false);

        if (!$savedOtp || !$otpExpired) {
            return back()->withErrors(['otp_input' => 'OTP tidak tersedia. Silakan kirim ulang.'])->withInput();
        }

        if (now()->greaterThan($otpExpired)) {
            return back()->withErrors(['otp_input' => 'OTP telah kadaluwarsa.'])->withInput();
        }

        if ($otpUsed) {
            return back()->withErrors(['otp_input' => 'OTP sudah digunakan.'])->withInput();
        }

        if ($request->otp_input != $savedOtp) {
            return back()->withErrors(['otp_input' => 'Kode OTP salah.'])->withInput();
        }

        // OTP valid
        $akun = Akun::create([
            'nama' => $request->nama,
            'nomor' => $request->nomor,
            'agama' => $request->agama,
            'email' => $request->email,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'kontak_rekan' => $request->kontak_rekan,
            'hubungan_rekan' => $request->hubungan_rekan,
            'kendaraan' => $request->kendaraan,
            'plat_kendaraan' => $request->plat_kendaraan,
            'verifikasi_pemilik' => 'none',
            'password' => Hash::make($request->password),
        ]);

        Session::put('otp_used', true); // Tandai OTP sudah digunakan

        Auth::guard('akun')->login($akun);

        // Opsional: hapus semua data OTP dari session
        Session::forget(['otp_code', 'otp_expired', 'otp_used']);

        return redirect()->route('home')->with('success', 'Berhasil mendaftar!');
    }
}