<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    // Role-based redirection logic here
    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'dog_owner') {
            return redirect()->route('dogowner.dashboard');
        } elseif ($user->role === 'hostel_owner') {
            return redirect()->route('hostelowner.dashboard');
        }

        return redirect('/home');
    }

}
