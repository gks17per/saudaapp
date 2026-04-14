<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // Add this line

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function username()
    {
        return 'username'; // Use 'username' instead of 'email' for login
    }

    protected function attemptLogin(Request $request)
    {
        // Attempt to log the user in using the username and password
        return Auth::attempt([
            'username' => $request->input('username'),
            'password' => $request->input('password')
        ]);
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if ($user) {
            return redirect()->back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'password' => 'The provided password is incorrect.',
                ]);
        }

        return redirect()->back()
            ->withInput($request->only('username'))
            ->withErrors([
                'username' => 'These credentials do not match our records.',
            ]);
    }
}
