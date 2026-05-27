<?php

namespace App\Livewire;

use Livewire\Component;
use App\Traits\ApiRequestHelper;
use Illuminate\Support\Facades\Auth;

class UserLogin extends Component
{
    use ApiRequestHelper;

    public $email = '';
    public $password = '';

    public function login()
    {
        $this->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $response = $this->callApi('POST', '/login', [
            'email'    => $this->email,
            'password' => $this->password,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $token = $data['token'];
            $userData = $data['user'];

            Auth::loginUsingId($userData['id']);
            $user = Auth::user();

            if ($user->role === 'admin') {
                Auth::logout();
                $this->addError('email', 'Please use the Admin Login page.');
                return;
            }

            session()->regenerate();
            session(['api_token' => $token]);

            return redirect('/user/dashboard');
        }

        if ($response->status() === 404) {
            $this->addError('email', 'API login route is commented/disabled.');
            return;
        }

        $this->addError('email', 'Invalid credentials. Please try again.');
    }

    public function render()
    {
        return view('livewire.user-login')->layout('layouts.guest');
    }
}
