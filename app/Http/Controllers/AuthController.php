<?php

namespace App\Http\Controllers;

use App\Mail\NewUserRegisteredMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // ── Login ──────────────────────────────────────────────
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('voucher.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // Attempt auth without logging in yet
        if (!Auth::validate($credentials)) {
            return back()->withErrors(['email' => t('البريد الإلكتروني أو كلمة المرور غير صحيحة.')])->onlyInput('email');
        }

        $user = User::where('email', $credentials['email'])->first();

        // Block if not approved (admins are always approved)
        if (!$user->isAdmin() && !$user->isApproved()) {
            return back()->withErrors([
                'email' => t('حسابك لا يزال قيد المراجعة. سيتم إشعارك بالبريد الإلكتروني عند تفعيل حسابك.'),
            ])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('voucher.index');
    }

    // ── Register ────────────────────────────────────────────
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('voucher.index');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'                  => 'required|string|max:100',
            'email'                 => 'required|email|unique:users,email',
            'phone'                 => 'required|string|max:20',
            'password'              => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'        => $data['name'],
            'email'       => $data['email'],
            'phone'       => $data['phone'],
            'password'    => Hash::make($data['password']),
            'role'        => 'user',
            'is_approved' => false,
        ]);

        // Notify admin by email
        try {
            Mail::to(env('ADMIN_EMAIL', 'ammar.bzns@outlook.com'))
                ->send(new NewUserRegisteredMail($user));
        } catch (\Throwable $e) {
            Log::error('Registration Mail Error: ' . $e->getMessage());
        }

        return redirect()->route('login')->with(
            'pending',
            t('تم إنشاء حسابك بنجاح! حسابك الآن قيد المراجعة من قِبَل المدير. ستصلك رسالة بريد إلكتروني عند تفعيله.')
        );
    }

    // ── Logout ──────────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
