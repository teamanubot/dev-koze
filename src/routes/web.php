<?php

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\PengaduanController;
use App\Livewire\Akun\AkunLogin;
use App\Livewire\HomePage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

/* NOTE: Do Not Remove
/ Livewire asset handling if using sub folder in domain
*/

Livewire::setUpdateRoute(function ($handle) {
    return Route::post(config('app.asset_prefix') . '/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get(config('app.asset_prefix') . '/livewire/livewire.js', $handle);
});
/*
/ END
*/
Route::get('/', HomePage::class)->name('home');
// Route::get('/cek-status', CekStatus::class )->name('cek-status');
Route::get('/login', AkunLogin::class)->name('akun.login');
Route::post('/send-otp', [OtpController::class, 'sendOtp'])->name('send.otp');
Route::get('/invoice/{id}', [InvoiceController::class, 'download'])->name('invoice.download');

Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showForm'])->name('akun.register');

// Submit register
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('akun.register.submit');

// Kirim OTP
Route::post('/send-otp', [OtpController::class, 'sendOtp'])->name('send.otp');

Route::get('/unit', [LandingController::class, 'index'])->name('landing');
Route::get('/unit/{unit}', [LandingController::class, 'showUnit'])->name('unit.show');
Route::get('/unit-saya', [LandingController::class, 'myUnits'])->name('unit.my');
// Route::get('/order', [LandingController::class, 'form'])->name('product.form');
Route::post('/get-midtrans-token', [MidtransController::class, 'token'])->name('midtrans.token');
Route::post('/midtrans-success', [MidtransController::class, 'handleSuccess'])->name('midtrans.success');
Route::post('/midtrans/webhook', [MidtransController::class, 'webhook'])->name('midtrans.webhook');

Route::post('/logout-akun', function () {
    Auth::guard('akun')->logout();
    return redirect('/');
})->name('akun.logout');

Route::middleware('auth:akun')->group(function () {
    Route::get('/profil', function () {
        return view('/'); // contoh halaman setelah login
    })->name('akun.profil');
});

Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
Route::get('/pengaduan/{pelaporan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
Route::post('/pengaduan/{pelaporan}/send', [PengaduanController::class, 'sendMessage'])->name('pengaduan.send');
Route::get('/pengaduan/{pelaporan}/messages', [PengaduanController::class, 'getMessages'])
    ->name('pengaduan.messages');