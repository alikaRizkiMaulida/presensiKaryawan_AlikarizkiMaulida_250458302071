<?php
namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Login extends Component
{
    public function render()
    {
        return view('livewire.auth.login');
    }
    public $email, $password;
    public function login()
    {
        $this->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 4 karakter.',
        ]);

        // 2. Cek user ada atau tidak
        $user = \App\Models\User::where('email', $this->email)->first();

        if (! $user) {
            $this->addError('email', 'Email tidak terdaftar.');
            return;
        }

        // 3. Cek password
        if (! Hash::check($this->password, $user->password)) {
            $this->addError('password', 'Password salah.');
            return;
        }
        // 4. Login
        Auth::login($user);
        session()->regenerate();

        // 5. Redirect sesuai role
        return match ($user->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'karyawan' => redirect()->route('karyawan.dashboard'),
            default    => redirect()->route('login'),
        };

        $this->addError('email', 'Email atau password salah.');
    }

}
