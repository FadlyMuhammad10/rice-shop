<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginPage extends Component
{
    public string $email = '';
    public string $password = '';

    protected function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required',
        ];
    }

    public function login()
    {
        Log::info('request all', $this->all());

        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate();
            $this->redirect(route('cms.dashboard'));
        } else {
            $this->addError('email', 'Email atau password salah');
        }
    }

    public function render()
    {
        return view('livewire.admin.login-page');
    }
}
