<?php

namespace App\Actions\Fortify;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Illuminate\Support\Facades\Auth;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        $user = Auth::user();

        if ($user) {
            // Generate API token for the session to support ApiRequestHelper
            $token = $user->createToken('api_token')->plainTextToken;
            session(['api_token' => $token]);

            if ($user->role === 'admin') {
                session()->put('admin_logged_in', true);
                return redirect('/admin/dashboard');
            }
        }

        return redirect('/user/dashboard');
    }
}
