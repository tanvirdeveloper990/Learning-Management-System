<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | ✅ এখন phone অথবা email — দুটোর যেকোনো একটা দিয়েই login করা যাবে।
    | ফর্মে একটাই field ("login") আছে, এখানে সেটা দেখে বুঝে নেওয়া হয় সেটা
    | email format কিনা (তাহলে email কলামে match) নাহলে phone কলামে match করে।
    |
    */

    use AuthenticatesUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    // ফর্মের input field এর নাম — এখন 'login' (phone বা email দুটোই এখানে আসতে পারে)
    public function username()
    {
        return 'login';
    }

    // ✅ 'login' field validate করা — required string, format যেটাই হোক
    protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => ['required', 'string'],
            'password'         => ['required', 'string'],
        ], [
            'login.required' => 'মোবাইল নম্বর অথবা ইমেইল দিন।',
        ]);
    }

    // ✅ মূল কাজ — input টা email format হলে email কলামে, নাহলে phone কলামে খুঁজবে
    protected function credentials(Request $request)
    {
        $login = $request->input($this->username());
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        return [
            $field     => $login,
            'password' => $request->password,
        ];
    }
    
    
     // ✅ Login successful হলে এই method call হয় — এখানে flash message সেট করছি
    protected function authenticated(Request $request, $user)
    {
        session()->flash('success', 'সফলভাবে লগইন হয়েছে! স্বাগতম, ' . $user->name);

        return redirect()->intended($this->redirectTo);
    }
}