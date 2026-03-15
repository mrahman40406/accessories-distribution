<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm(): \Illuminate\View\View
    {
        return view('auth.login');
    }

    public function login(Request $request): \Illuminate\Http\RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Simple authentication - check against database or hardcoded credentials
        $user = User::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            $request->session()->put('logged_in', true);
            $request->session()->put('user_id', $user->id);
            $request->session()->put('username', $user->name);

            return redirect()->route('accessories.index');
        }

        // Also allow hardcoded credentials for backup
        if ($credentials['email'] === 'mahfuz.sks@outlook.com' && $credentials['password'] === '12345678') {
            $request->session()->put('logged_in', true);
            $request->session()->put('user_id', 1);
            $request->session()->put('username', 'Mahfuz');

            return redirect()->route('accessories.index');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'ভুল ইমেইল বা পাসওয়ার্ড।',
            ]);
    }

    public function logout(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->session()->forget(['logged_in', 'user_id', 'username']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
