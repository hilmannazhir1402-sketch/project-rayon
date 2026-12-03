<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\ActivityLog;
use App\Models\Student;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Display the login page.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an authentication request using email or username.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $login = $request->string('login')->trim()->toString();
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $authenticated = Auth::attempt(
            [$field => $login, 'password' => $request->string('password')->toString()],
            $request->boolean('remember')
        );

        if (! $authenticated) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors(['login' => 'Username/email atau password salah.']);
        }

        $request->session()->regenerate();

        ActivityLog::query()->create([
            'user_id' => Auth::id(),
            'aksi' => 'LOGIN',
            'modul' => 'Auth',
            'deskripsi' => 'Pengguna '.Auth::user()?->username.' berhasil login.',
        ]);

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Display the student self-registration page.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Display the forgot password guidance page.
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle a registration request and create a siswa user inside a transaction.
     * The new account is not logged in automatically: the user must sign in first.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $user = User::query()->create([
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => User::ROLE_SISWA,
            ]);

            if (! empty($validated['nis'])) {
                Student::query()
                    ->where('nis', $validated['nis'])
                    ->whereNull('user_id')
                    ->update(['user_id' => $user->id]);
            }

            ActivityLog::query()->create([
                'user_id' => $user->id,
                'aksi' => 'REGISTER',
                'modul' => 'Auth',
                'deskripsi' => 'Registrasi akun siswa baru: '.$user->username.'.',
            ]);

            return $user;
        });

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil! Silakan masuk dengan username dan password Anda.')
            ->with('registered_username', $user->username);
    }

    /**
     * Log the authenticated user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user !== null) {
            ActivityLog::query()->create([
                'user_id' => $user->id,
                'aksi' => 'LOGOUT',
                'modul' => 'Auth',
                'deskripsi' => 'Pengguna '.$user->username.' keluar dari sistem.',
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }
}
