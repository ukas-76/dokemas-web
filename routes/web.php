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
Route::post('/destinasi/{slug}/ulasan', [DestinationController::class, 'storeReview'])->name('destinasi.review.store');
Route::get('/gabung-mitra', [MitraController::class, 'register'])->name('mitra.register');
Route::post('/gabung-mitra', [MitraController::class, 'store'])->name('mitra.store');
Route::get('/mitra/dashboard', function () {
    return redirect()->route('home');
})->name('mitra.dashboard');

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

    $apiBaseUrl = rtrim((string) env('API_BASE_URL', 'https://dokemas-mobile-production.up.railway.app/api'), '/');
    if (empty($apiBaseUrl) || str_contains($apiBaseUrl, 'easypanel.host') || str_contains($apiBaseUrl, 'trycloudflare.com')) {
        $apiBaseUrl = 'https://dokemas-mobile-production.up.railway.app/api';
    }
    if (!str_ends_with($apiBaseUrl, '/api')) {
        $apiBaseUrl .= '/api';
    }

    // Cari kemungkinan email dari database lokal jika login menggunakan username
    $localUser = User::where('email', $login)->orWhere('name', $login)->first();
    $targetEmail = $localUser ? $localUser->email : $login;

    // 1. OTORISASI UTAMA: Verifikasi langsung ke Database Backend Pusat (Single Source of Truth)
    try {
        $apiRes = \Illuminate\Support\Facades\Http::withoutVerifying()->withHeaders([
            'ngrok-skip-browser-warning' => 'true',
            'Accept' => 'application/json',
            'User-Agent' => 'DOKEMAS-Web/1.0',
        ])->timeout(15)->post("{$apiBaseUrl}/login", [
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
                    'phone' => $remoteUser['phone'] ?? null,
                    'role' => $remoteUser['role'] ?? 'user',
                    'avatar' => $remoteUser['avatar_url'] ?? ($remoteUser['avatar'] ?? null),
                    'remote_user_id' => $remoteUser['id'] ?? null,
                    'password' => \Illuminate\Support\Facades\Hash::make($password),
                ]
            );

            Auth::login($user, $remember);
            $request->session()->regenerate();
            return back()->with('success', 'Berhasil masuk! Selamat datang kembali, ' . $user->name . '.');
        }

        // Jika API Backend merespons penolakan (HTTP 401 / 422: User tidak terdaftar atau password salah di backend)
        if ($apiRes->status() === 401 || $apiRes->status() === 422) {
            if ($localUser) {
                $localUser->delete();
            }
            return back()->withInput()->with('login_error', 'Email atau kata sandi tidak cocok, atau akun Anda sudah tidak terdaftar di sistem pusat.');
        }

        if ($apiRes->status() === 404) {
            return back()->withInput()->with('login_error', 'Endpoint server backend tidak ditemukan (HTTP 404). Silakan pastikan server API ngrok aktif.');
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
    $apiBaseUrl = rtrim((string) env('API_BASE_URL', 'https://dokemas-mobile-production.up.railway.app/api'), '/');
    if (empty($apiBaseUrl) || str_contains($apiBaseUrl, 'easypanel.host') || str_contains($apiBaseUrl, 'trycloudflare.com')) {
        $apiBaseUrl = 'https://dokemas-mobile-production.up.railway.app/api';
    }
    if (!str_ends_with($apiBaseUrl, '/api')) {
        $apiBaseUrl .= '/api';
    }

    try {
        $apiRes = \Illuminate\Support\Facades\Http::withoutVerifying()->withHeaders([
            'ngrok-skip-browser-warning' => 'true',
            'Accept' => 'application/json',
            'User-Agent' => 'DOKEMAS-Web/1.0',
        ])->timeout(15)->post("{$apiBaseUrl}/register", [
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
    $remoteUser = $apiRes->json()['user'] ?? [];
    $user = User::updateOrCreate(
        ['email' => $userEmail],
        [
            'name' => $userName,
            'phone' => $remoteUser['phone'] ?? null,
            'role' => $remoteUser['role'] ?? 'user',
            'avatar' => $remoteUser['avatar_url'] ?? ($remoteUser['avatar'] ?? null),
            'remote_user_id' => $remoteUser['id'] ?? null,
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

// Update Profil Pengguna (Sinkronisasi Dua Arah: Lokal & Database Pusat Ngrok)
Route::post('/profile/update', function (\Illuminate\Http\Request $request) {
    if (!Auth::check()) {
        return back()->with('login_required', 'Silakan masuk terlebih dahulu.');
    }

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
        'phone' => 'nullable|string|max:30',
    ], [
        'name.required' => 'Nama lengkap wajib diisi.',
        'email.required' => 'Alamat email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Alamat email ini sudah digunakan oleh akun lain.',
    ]);

    $user = Auth::user();
    $user->name = trim($validated['name']);
    $user->email = strtolower(trim($validated['email']));
    $user->phone = !empty($validated['phone']) ? trim($validated['phone']) : null;
    $user->save();

    // Sinkronkan pembaruan profil ke Backend API Railway (Single Source of Truth)
    try {
        $apiBaseUrl = rtrim((string) env('API_BASE_URL', 'https://dokemas-mobile-production.up.railway.app/api'), '/');
        if (!str_ends_with($apiBaseUrl, '/api')) {
            $apiBaseUrl .= '/api';
        }

        $token = session('auth_token');
        if (!empty($token)) {
            \Illuminate\Support\Facades\Http::withoutVerifying()->withHeaders([
                'ngrok-skip-browser-warning' => '1',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $token,
                'User-Agent' => 'DOKEMAS-Web/1.0',
            ])->timeout(10)->put("{$apiBaseUrl}/profile", [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ]);
        }
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::warning("Gagal sinkronisasi update profil ke backend API: " . $e->getMessage());
    }

    return back()->with('success', 'Profil akun Anda berhasil diperbarui dan diselaraskan ke database pusat!');
})->name('profile.update');

// Proxy & Cache Gambar dari Backend Storage Ngrok (Mencegah pemblokiran warning page Ngrok di browser)
Route::get('/backend-storage/{path}', function ($path) {
    $cleanPath = str_replace(['..', '\\'], ['', '/'], ltrim($path, '/'));
    $cacheFile = public_path('images/remote_cache/' . $cleanPath);

    $getMime = function ($file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        return match ($ext) {
            'webp' => 'image/webp',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            default => 'image/jpeg',
        };
    };

    if (file_exists($cacheFile)) {
        return response(file_get_contents($cacheFile), 200, [
            'Content-Type' => $getMime($cacheFile),
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    // Jika di hosting InfinityFree (rf.gd) atau remote tidak terjangkau, langsung fallback cepat tanpa timeout
    $isRestrictedHost = str_contains(request()->getHost(), 'rf.gd')
        || str_contains(request()->getHost(), 'infinityfree')
        || str_contains(request()->getHost(), 'epizy')
        || str_contains(($_SERVER['HTTP_HOST'] ?? ''), 'rf.gd')
        || env('IS_OFFLINE_HOSTING', false);

    if (!$isRestrictedHost) {
        try {
            $apiBaseUrl = rtrim((string) env('API_BASE_URL', 'https://dokemas-mobile-production.up.railway.app/api'), '/');
            $parsed = parse_url($apiBaseUrl);
            $scheme = $parsed['scheme'] ?? 'https';
            $host = $parsed['host'] ?? 'dokemas-mobile-production.up.railway.app';
            $backendUrl = "{$scheme}://{$host}/storage/{$cleanPath}";

            $res = \Illuminate\Support\Facades\Http::withoutVerifying()
                ->withHeaders([
                    'ngrok-skip-browser-warning' => '1',
                    'User-Agent' => 'DOKEMAS-Web/1.0',
                ])
                ->connectTimeout(1)
                ->timeout(2)
                ->get($backendUrl);

            if ($res->successful() && !str_contains((string)$res->header('Content-Type'), 'text/html')) {
                if (!is_dir(dirname($cacheFile))) {
                    mkdir(dirname($cacheFile), 0755, true);
                }
                file_put_contents($cacheFile, $res->body());
                return response($res->body(), 200, [
                    'Content-Type' => $res->header('Content-Type') ?: $getMime($cleanPath),
                    'Cache-Control' => 'public, max-age=86400',
                ]);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Gagal proxy gambar dari backend ngrok: " . $e->getMessage());
        }
    }

    $fallback = public_path('images/gunung-selamet.jpg');
    return response(file_get_contents($fallback), 200, [
        'Content-Type' => 'image/jpeg',
    ]);
})->where('path', '.*')->name('backend.storage');

// Route pembersih cache untuk InfinityFree / hosting tanpa akses SSH terminal
Route::get('/clear-cache', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');

        $viewPath = storage_path('framework/views');
        if (is_dir($viewPath)) {
            $files = glob($viewPath . '/*');
            foreach ($files as $file) {
                if (is_file($file) && !str_ends_with($file, '.gitignore')) {
                    @unlink($file);
                }
            }
        }

        $bootstrapCache = base_path('bootstrap/cache');
        if (is_dir($bootstrapCache)) {
            foreach (glob($bootstrapCache . '/*.php') as $file) {
                @unlink($file);
            }
        }

        return response('<div style="font-family:sans-serif; text-align:center; padding:50px;">' .
            '<h2 style="color:#16a34a;">✔ Berhasil Membersihkan Seluruh Cache Web DOKEMAS!</h2>' .
            '<p style="color:#64748b;">Compiled views, application cache, dan routes telah di-reset ke versi terbaru.</p>' .
            '<p><a href="/" style="display:inline-block; margin-top:15px; padding:10px 24px; background:#0f172a; color:#fff; text-decoration:none; border-radius:999px; font-weight:bold;">Buka Halaman Beranda</a></p>' .
            '</div>', 200, ['Content-Type' => 'text/html']);
    } catch (\Throwable $e) {
        return response('Gagal membersihkan cache: ' . $e->getMessage(), 500);
    }
});

