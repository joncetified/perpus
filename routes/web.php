<?php

use App\Http\Controllers\MyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [MyController::class, 'showLogin'])->name('login');
Route::post('/login', [MyController::class, 'login']);
Route::get('/logout', [MyController::class, 'logout'])->name('logout');
Route::get('/register', [MyController::class, 'showRegister'])->name('register');
Route::post('/register', [MyController::class, 'registerPost'])->name('register.post');
Route::get('/activate/{token}', [MyController::class, 'activate'])->name('activate');

// Legal Pages
Route::view('/terms', 'terms')->name('terms');
Route::view('/privacy', 'privacy')->name('privacy');

// Forgot Password
Route::get('/forgot-password', [MyController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [MyController::class, 'submitForgotPassword'])->name('password.email');
Route::get('/reset-password/{token}', [MyController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [MyController::class, 'submitResetPasswordForm'])->name('password.update');

// Email verification: show notice after registering, manual verify form, and resend
Route::get('/verification/notice', [MyController::class, 'showVerificationNotice'])->name('verification.notice');
Route::get('/verify', [MyController::class, 'showVerifyForm'])->name('verification.form');
Route::post('/verify', [MyController::class, 'verifyPost'])->name('verification.post');
Route::post('/resend-activation', [MyController::class, 'resendActivation'])->name('activation.resend');

Route::get('/home', [MyController::class, 'home']);
Route::get('/databuku', [MyController::class, 'books']);
Route::post('/databuku/store', [MyController::class, 'simpant']);
Route::post('/databuku/update/{id}', [MyController::class, 'simpane']);
Route::get('/databuku/delete/{id}', [MyController::class, 'delete']);

Route::get('/holidays', [App\Http\Controllers\MyController::class, 'holidays']);
Route::post('/holidays/store', [App\Http\Controllers\MyController::class, 'storeHoliday']);
Route::get('/holidays/delete/{id}', [App\Http\Controllers\MyController::class, 'deleteHoliday']);


Route::get('/datamasuk', [MyController::class, 'dataMasukBuku']);
Route::post('/datamasuk/store', [MyController::class, 'simpanDataMasuk']);
Route::post('/datamasuk/update', [MyController::class, 'updateDataMasuk']);
Route::match(['put', 'post'], '/datamasuk/update/{id}', [MyController::class, 'updateDataMasuk']); // Fallback for cached JS (PUT) & new JS (POST)
Route::get('/datamasuk/hapus/{id}', [MyController::class, 'hapusDataMasuk']);

Route::get('/datakategori', [MyController::class, 'kategori']);
Route::post('/datakategori/store', [MyController::class, 'storeKategori']);
Route::post('/datakategori/update', [MyController::class, 'updateKategori']);
Route::get('/datakategori/hapus/{id}', [MyController::class, 'deleteKategori']);

Route::get('/peminjaman', [MyController::class, 'peminjaman']);
Route::post('/peminjaman/store', [MyController::class, 'simpanPeminjaman']);
Route::post('/peminjaman/update', [MyController::class, 'updatePeminjaman']);
Route::get('/peminjaman/hapus/{id}', [MyController::class, 'hapusPeminjaman']);
Route::get('/peminjaman/kembalikan/{id}', [MyController::class, 'kembalikanPeminjaman']);
Route::get('/peminjaman/approve/{id}', [MyController::class, 'approvePeminjaman']);
Route::get('/peminjaman/reject/{id}', [MyController::class, 'rejectPeminjaman']);

Route::get('/datauser', [MyController::class, 'dataUser']);
Route::post('/datauser/store', [MyController::class, 'storeUsers']);
Route::post('/datauser/update/{id}', [MyController::class, 'updateUser']);
Route::get('/user/edit/{id}', [MyController::class, 'editUser']);
Route::post('/user/update', [MyController::class, 'updateUser']); // existing? need to check
Route::get('/user/delete/{id}', [MyController::class, 'deleteUser']);
Route::get('/user/reset/{id}', [MyController::class, 'resetPassword']);
Route::get('/formfilter', [MyController::class, 'laporan']);

// ------------------- laporan masuk untuk buku peminjaman -----------------
Route::get('/laporan/grafik', [MyController::class, 'laporanGrafik']);
Route::get('/laporanpeminjaman', [MyController::class, 'laporanPeminjaman']);
Route::get('/laporanpeminjaman/print', [MyController::class, 'printPeminjaman']);
Route::get('/laporanpeminjaman/pdf', [MyController::class, 'pdfPeminjaman']);
Route::get('/laporanpeminjaman/excel', [MyController::class, 'excelPeminjaman']);

// ------------------- laporan masuk untuk buku masuk ----------------------
Route::get('/laporanmasuk', [MyController::class, 'laporanMasuk']);
Route::get('/laporanmasuk/print', [MyController::class, 'printMasuk']);
Route::get('/laporanmasuk/pdf', [MyController::class, 'pdfMasuk']);
Route::get('/laporanmasuk/excel', [MyController::class, 'excelMasuk']);

// ------------------- KOLEKSI & RIWAYAT (untuk anggota) -------------------
Route::get('/koleksi', [MyController::class, 'koleksiBuku']);
Route::get('/koleksipribadi', [MyController::class, 'koleksiPribadi']);
Route::post('/api/bookmark/{id}', [MyController::class, 'toggleBookmark']);
Route::get('/api/search-books', [MyController::class, 'apiSearchBooks']);
Route::get('/riwayat', [MyController::class, 'riwayatPeminjaman']);
Route::post('/peminjaman/pinjam/{id}', [MyController::class, 'pinjamBuku']);
Route::get('/kembalikan_buku_anggota/{id}', [MyController::class, 'kembalikanBukuAnggota']);
Route::get('/peminjaman/batal/{id}', [MyController::class, 'batalkanPeminjamanAnggota']);
Route::get('/peminjaman/perpanjang/{id}', [MyController::class, 'perpanjangBuku']);

Route::get('/permissions', [MyController::class, 'permissionSettings']);
Route::post('/permissions/update', [MyController::class, 'updatePermissions']);

Route::get('/settings', [MyController::class, 'settingsIndex']);
Route::post('/settings/update', [MyController::class, 'settingsUpdate']);

Route::get('/trash', [MyController::class, 'trash']);
Route::get('/restore/{table}/{id}', [MyController::class, 'restore']);
Route::get('/force-delete/{table}/{id}', [MyController::class, 'forceDelete']);

Route::get('/profile', [MyController::class, 'myProfile']);
Route::post('/profile/update', [MyController::class, 'updateProfile']);
Route::get('/activity-logs', [MyController::class, 'activityLogs']);
