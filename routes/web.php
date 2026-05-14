<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MahasiswaController;

// ------------------------------
// DASHBOARD
// ------------------------------
Route::get('/', function () {
    return redirect('/dashboard');
});
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// ------------------------------
// LOGIN ADMIN
// ------------------------------
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');
Route::post('/admin/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->only('username', 'password');
    if (Auth::guard('admin')->attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }
    return back()->with('error', 'Username atau password salah!');
})->name('admin.login.post');
Route::post('/admin/logout', function (Illuminate\Http\Request $request) {
    Auth::guard('admin')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('dashboard');
})->name('admin.logout');

// ------------------------------
// PEMBAYARAN KAS (LENGKAP!)
// ------------------------------
Route::get('/pembayaran_kas', [\App\Http\Controllers\PembayaranKasController::class, 'index'])->name('pembayaran_kas.index');

Route::middleware('is.admin')->group(function () {
    Route::get('/pembayaran_kas/create', [\App\Http\Controllers\PembayaranKasController::class, 'create'])->name('pembayaran_kas.create');
    Route::post('/pembayaran_kas', [\App\Http\Controllers\PembayaranKasController::class, 'store'])->name('pembayaran_kas.store');
    Route::get('/pembayaran_kas/{pembayaranKas}/edit', [\App\Http\Controllers\PembayaranKasController::class, 'edit'])->name('pembayaran_kas.edit');
    Route::put('/pembayaran_kas/{pembayaranKas}', [\App\Http\Controllers\PembayaranKasController::class, 'update'])->name('pembayaran_kas.update');
    Route::delete('/pembayaran_kas/{pembayaranKas}', [\App\Http\Controllers\PembayaranKasController::class, 'destroy'])->name('pembayaran_kas.destroy');
});

Route::get('/pembayaran_kas/{pembayaranKas}', function ($pembayaranKas) {
    $pembayaranKas = \App\Models\PembayaranKas::with('mahasiswa')->findOrFail($pembayaranKas);
    return view('pembayaran_kas.show', compact('pembayaranKas'));
})->name('pembayaran_kas.show');

// ------------------------------
// MAHASISWA
// ------------------------------
Route::middleware('is.admin')->group(function () {
    Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
    Route::get('/mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
    Route::put('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
    Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
Route::get('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'show'])->name('mahasiswa.show');

// ------------------------------
// MAHASISWA (YANG SUDAH BERHASIL! JANGAN DIUBAH!)
// ------------------------------