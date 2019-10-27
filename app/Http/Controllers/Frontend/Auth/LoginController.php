<?php

namespace App\Http\Controllers\Frontend\Auth;

use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected const GUARD_NAME = 'community';

    protected $redirectTo = 'frontend.login';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function loginForm()
    {
        if (auth()->check()) {
            return redirect()->back();
        }
        return view('frontend.auth.login');
    }

    public function login(Request $request)
    {
        auth()->guard(self::GUARD_NAME)
            ->attempt([
                'email' => $request->email,
                'password' => $request->password
            ]);
        if (auth()->guard(self::GUARD_NAME)->check()) {
            return redirect(route('frontend.home'));
        }
        return response()->json(['auth' => false], 401);
    }

    public function logout(): RedirectResponse
    {
        auth()->guard(self::GUARD_NAME)->logout();
        return redirect(route($this->redirectTo));
    }
}
