<?php

use App\Models\User;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'login' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    $user = User::query()
        ->where('username', $credentials['login'])
        ->orWhere('contact_number', $credentials['login'])
        ->first();

    if (! $user || ! $user->is_active || ! Hash::check($credentials['password'], $user->password)) {
        throw ValidationException::withMessages([
            'login' => 'The provided credentials do not match our records.',
        ]);
    }

    Auth::login($user, $request->boolean('remember'));
    $request->session()->regenerate();

    return redirect()->route('dashboard');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::view('/crop-management', 'crop-management.index')->name('crop-management.index');
    Route::view('/task-management', 'task-management.index')->name('task-management.index');
    Route::view('/monitoring', 'monitoring.index')->name('monitoring.index');
    Route::view('/fertilizer-computation', 'fertilizer-computation.index')->name('fertilizer-computation.index');
    Route::view('/reports', 'reports.index')->name('reports.index');

    Route::resource('users', UserController::class)->except(['show']);
});
