<?php

namespace App\Livewire\Akun;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class AkunLogin extends Component
{
    public $email;
    public $password;
    public $showPassword = false;

    public function toggleShowPassword()
    {
        $this->showPassword = !$this->showPassword;
    }

    public function login()
    {
        $credentials = [
            'email' => $this->email,
            'password' => $this->password,
        ];

        // Coba login guard 'akun' dulu
        if (Auth::guard('akun')->attempt($credentials)) {
            session()->regenerate();
            activity()->log('Login');
            return redirect('/unit'); // redirect akun
        }

        // Jika gagal, coba login guard 'pemilik'
        if (Auth::guard('pemilik')->attempt($credentials)) {
            session()->regenerate();
            activity()->log('Login');
            return redirect('/pemilik'); // redirect pemilik
        }

        // Jika keduanya gagal
        $this->addError('email', 'Email atau password salah.');
    }

    public function render()
    {
        return view('livewire.akun.login');
    }
}
