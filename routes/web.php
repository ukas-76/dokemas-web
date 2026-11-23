<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\MitraController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/destinasi', [DestinationController::class, 'index'])->name('destinasi.index');
Route::get('/destinasi/{slug}', [DestinationController::class, 'show'])->name('destinasi.show');
Route::get('/gabung-mitra', [MitraController::class, 'register'])->name('mitra.register');
Route::post('/gabung-mitra', [MitraController::class, 'store'])->name('mitra.store');
Route::get('/mitra/dashboard', [MitraController::class, 'dashboard'])->name('mitra.dashboard');

// Endpoint Aksi & Integrasi Dashboard Mitra
Route::post('/mitra/destination/update', [MitraController::class, 'updateDestination'])->name('mitra.destination.update');
Route::post('/mitra/tickets/validate', [MitraController::class, 'validateTicket'])->name('mitra.tickets.validate');
Route::post('/mitra/status/update', [MitraController::class, 'updateStatus'])->name('mitra.status.update');
Route::post('/mitra/capacity/update', [MitraController::class, 'updateCapacity'])->name('mitra.capacity.update');
Route::post('/mitra/announcement/publish', [MitraController::class, 'publishAnnouncement'])->name('mitra.announcement.publish');

// Autentikasi Pengguna (Masuk & Keluar)
Route::get('/auth/google', function () {
    // Jika Socialite terinstall dan terkonfigurasi di env
    if (class_exists(\Laravel\Socialite\Facades\Socialite::class) && config('services.google.client_id')) {
        return \Laravel\Socialite\Facades\Socialite::driver('google')->redirect();
    }

    // Simulasi Login Cepat dengan Akun Google untuk Development
    $user = User::firstOrCreate(
        ['email' => 'wisatawan.google@gmail.com'],
        [
            'name' => 'Wisatawan Google (Banyumas)',
            'password' => bcrypt('google_auth_demo_secret'),
        ]
    );
    Auth::login($user, true);
    request()->session()->regenerate();

    return redirect()->intended('/')->with('success', 'Berhasil masuk dengan akun Google!');
})->name('login.google');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $login = trim($request->input('login', $request->input('email', '')));
    $password = (string) $request->input('password', '');
    $remember = $request->boolean('remember');

    if (empty($login) || empty($password)) {
        return back()->withInput()->with('login_error', 'Silakan masukkan username atau email dan kata sandi Anda.');
    }

    $apiBaseUrl = env('API_BASE_URL');
    if (!$apiBaseUrl || str_contains($apiBaseUrl, 'easypanel.host') || str_contains($apiBaseUrl, 'trycloudflare.com')) {
        $apiBaseUrl = 'https://nomadically-premethodical-bobbye.ngrok-free.dev/api';
    }
    $apiBaseUrl = rtrim($apiBaseUrl, '/');

    // Cari kemungkinan email dari database lokal jika login menggunakan username
    $localUser = User::where('email', $login)->orWhere('name', $login)->first();
    $targetEmail = $localUser ? $localUser->email : $login;

    // 1. OTORISASI UTAMA: Verifikasi langsung ke Database Backend Pusat (Single Source of Truth)
    try {
        $apiRes = \Illuminate\Support\Facades\Http::withHeaders([
            'ngrok-skip-browser-warning' => 'true',
            'Accept' => 'application/json',
        ])->timeout(8)->post("{$apiBaseUrl}/login", [
            'email' => $targetEmail,
            'password' => $password,
        ]);

        if ($apiRes->successful() && isset($apiRes->json()['user'])) {
            $remoteUser = $apiRes->json()['user'];
            $token = $apiRes->json()['token'] ?? null;
            if ($token) {
                session(['auth_token' => $token]);
            }

            // Sinkronkan akun user resmi ke database lokal
            $user = User::updateOrCreate(
                ['email' => $remoteUser['email']],
                [
                    'name' => $remoteUser['name'] ?? ($localUser ? $localUser->name : $login),
                    'password' => \Illuminate\Support\Facades\Hash::make($password),
                ]
            );

            Auth::login($user, $remember);
            $request->session()->regenerate();
            return back()->with('success', 'Berhasil masuk! Selamat datang kembali, ' . $user->name . '.');
        }

        // Jika API Backend merespons penolakan (HTTP 401 / 422: User tidak terdaftar atau password salah di backend)
        if ($apiRes->status() === 401 || $apiRes->status() === 422) {
            // Jika akun ini sempat ada di lokal tapi sudah dihapus di backend pusat, bersihkan dari lokal
            if ($localUser) {
                $localUser->delete();
            }
            return back()->withInput()->with('login_error', 'Email atau kata sandi tidak cocok, atau akun Anda sudah tidak terdaftar di sistem pusat.');
        }
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::warning("Gagal verifikasi login ke API pusat: " . $e->getMessage());

        // Fallback hanya jika server backend offline/timeout dan user ada di lokal
        if ($localUser && \Illuminate\Support\Facades\Hash::check($password, $localUser->password)) {
            Auth::login($localUser, $remember);
            $request->session()->regenerate();
            return back()->with('success', 'Berhasil masuk (Mode Offline)! Selamat datang, ' . $localUser->name . '.');
        }
    }

    return back()->withInput()->with('login_error', 'Username/email atau kata sandi tidak cocok. Silakan periksa kembali.');
})->name('login');

Route::post('/register', function (\Illuminate\Http\Request $request) {
    $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6', 'confirmed'],
    ], [
        'name.required' => 'Nama lengkap wajib diisi.',
        'email.required' => 'Alamat email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Alamat email ini sudah terdaftar. Silakan gunakan menu Masuk.',
        'password.required' => 'Kata sandi wajib diisi.',
        'password.min' => 'Kata sandi minimal 6 karakter.',
        'password.confirmed' => 'Konfirmasi kata sandi tidak cocok. Pastikan kedua kolom kata sandi sama.',
    ]);

    if ($validator->fails()) {
        return back()->withInput()->with('register_error', $validator->errors()->first());
    }

    $userName = trim($request->input('name'));
    $userEmail = strtolower(trim($request->input('email')));
    $plainPassword = $request->input('password');

    // 1. Sinkronisasi ke Backend API Pusat (Single Source of Truth)
    $apiBaseUrl = env('API_BASE_URL');
    if (!$apiBaseUrl || str_contains($apiBaseUrl, 'easypanel.host') || str_contains($apiBaseUrl, 'trycloudflare.com')) {
        $apiBaseUrl = 'https://nomadically-premethodical-bobbye.ngrok-free.dev/api';
    }
    $apiBaseUrl = rtrim($apiBaseUrl, '/');

    try {
        $apiRes = \Illuminate\Support\Facades\Http::withHeaders([
            'ngrok-skip-browser-warning' => 'true',
            'Accept' => 'application/json',
        ])->timeout(8)->post("{$apiBaseUrl}/register", [
            'name' => $userName,
            'email' => $userEmail,
            'password' => $plainPassword,
            'password_confirmation' => $request->input('password_confirmation', $plainPassword),
        ]);

        if ($apiRes->successful()) {
            $token = $apiRes->json()['token'] ?? null;
            if ($token) {
                session(['auth_token' => $token]);
            }
            \Illuminate\Support\Facades\Log::info("Berhasil sinkronisasi registrasi user ke Database Pusat: " . $userEmail);
        } else {
            \Illuminate\Support\Facades\Log::warning("Registrasi API pusat response HTTP " . $apiRes->status() . ": " . $apiRes->body());
            $errorMsg = $apiRes->json()['message'] ?? 'Pendaftaran tidak dapat diproses oleh server pusat.';
            return back()->withInput()->with('register_error', $errorMsg);
        }
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::warning("Gagal sinkronisasi registrasi user ke API pusat: " . $e->getMessage());
    }

    // 2. Simpan atau sinkronkan akun ke database lokal web
    $user = User::updateOrCreate(
        ['email' => $userEmail],
        [
            'name' => $userName,
            'password' => \Illuminate\Support\Facades\Hash::make($plainPassword),
        ]
    );

    Auth::login($user);
    $request->session()->regenerate();

    return back()->with('success', 'Akun berhasil didaftarkan! Selamat datang di DOKEMAS Banyumas, ' . $user->name . '.');
})->name('register');

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return back()->with('success', 'Berhasil keluar.');
})->name('logout');

// Update Profil Pengguna
Route::post('/profile/update', function (\Illuminate\Http\Request $request) {
    if (!Auth::check()) {
        return back()->with('login_required', 'Silakan masuk terlebih dahulu.');
    }

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
    ]);

    $user = Auth::user();
    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->save();

    return back()->with('success', 'Profil akun Anda berhasil diperbarui!');
})->name('profile.update');
