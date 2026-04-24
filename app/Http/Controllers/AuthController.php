<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function home(): View|RedirectResponse
    {
        if (auth()->check()) {
            return $this->redirectToDashboard(auth()->user());
        }

        return view('auth.login', ['role' => 'siswa']);
    }

    public function showLogin(string $role): View|RedirectResponse
    {
        abort_unless(in_array($role, ['admin', 'siswa'], true), 404);

        if (auth()->check()) {
            return $this->redirectToDashboard(auth()->user());
        }

        return view('auth.login', ['role' => $role]);
    }

    public function login(Request $request, string $role): RedirectResponse
    {
        abort_unless(in_array($role, ['admin', 'siswa'], true), 404);

        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $credentials['role'] = $role;
        $credentials['is_active'] = true;

        if (! auth()->attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['username' => 'Username atau password tidak valid.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        ActivityLog::log(
            'LOGIN',
            "Berhasil masuk ke sistem sebagai " . ($role === 'admin' ? 'Admin' : 'Siswa'),
            User::class,
            auth()->id(),
        );

        return $this->redirectToDashboard($request->user())
            ->with('success', 'Login berhasil. Selamat datang kembali.');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (auth()->check()) {
            return $this->redirectToDashboard(auth()->user());
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'student_number' => ['nullable', 'string', 'max:50', 'unique:users,student_number'],
            'class_name' => ['required', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        $profilePhoto = $validated['profile_photo'] ?? null;
        unset($validated['profile_photo']);

        $user = User::create([
            ...$validated,
            'role' => 'siswa',
            'is_active' => true,
        ]);

        if ($profilePhoto) {
            $user->storeProfilePhoto($profilePhoto);
        }

        auth()->login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('student.dashboard')
            ->with('success', 'Pendaftaran berhasil. Akun siswa Anda sudah aktif.');
    }

    public function logout(Request $request): RedirectResponse
    {
        ActivityLog::log(
            'LOGOUT',
            'Keluar dari sistem',
            User::class,
            auth()->id(),
        );

        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Anda telah keluar dari sistem.');
    }

    private function redirectToDashboard(User $user): RedirectResponse
    {
        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'student.dashboard');
    }
}
