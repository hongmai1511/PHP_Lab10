<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return to_route('admin.dashboard');
        }

        return view('admin_login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'admin_email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        if (! Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['admin_email' => 'Email hoặc mật khẩu không đúng.'])
                ->onlyInput('admin_email');
        }

        $request->session()->regenerate();

        return to_route('admin.dashboard');
    }

    public function dashboard(): View
    {
        return view('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('admin.login');
    }
}
