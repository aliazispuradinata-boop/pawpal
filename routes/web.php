<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Penitipan2Controller;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminKucingController;

// =================== MAIN ===================
Route::get('/', function () {
    return view('login');
});

// =================== AUTH ===================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/regis', [AuthController::class, 'showRegistrationForm'])->name('regis');
Route::post('/regis', [AuthController::class, 'register'])->name('regis.submit');

// =================== USER ===================
Route::get('/beranda', [AuthController::class, 'showBeranda'])->name('beranda');
Route::get('/akun', [AuthController::class, 'showAkunSaya'])->name('akun');
Route::get('/kucingsaya', [AuthController::class, 'showkucingsaya'])->name('kucingsaya');
Route::get('/foto-kucing/{id}', [Penitipan2Controller::class, 'showFotoKucing'])->name('foto.kucing');
Route::get('/foto-pemilik/{id}', [Penitipan2Controller::class, 'showFotoPemilik'])->name('foto.pemilik');
Route::get('/penitipan2', [AuthController::class, 'showpenitipan2'])->name('penitipan2');
Route::get('/hubungikami', [AuthController::class, 'showhubungikami'])->name('hubungikami');
Route::get('/metode-pembayaran', [AuthController::class, 'showMetodePembayaran'])->name('metode.pembayaran');

// =================== PENITIPAN ===================
Route::get('/penitipan', [Penitipan2Controller::class, 'index'])->name('penitipan.index');
    Route::get('/penitipan/create', [Penitipan2Controller::class, 'create'])->name('penitipan.create');

    Route::post('/penitipan/store', [Penitipan2Controller::class, 'store'])->name('penitipan.store');


// =================== PEMBAYARAN ===================
Route::get('/virtual-account/{penitipan_id?}', [PembayaranController::class, 'showVirtualAccount'])->name('virtual.account');
Route::post('/virtual-account/confirm', [Penitipan2Controller::class, 'confirmPayment'])->name('virtual.account.confirm');

Route::get('/pembayaran/{penitipan_id}', [PembayaranController::class, 'create'])->name('pembayaran.create');
Route::post('/pembayaran/{penitipan_id}', [PembayaranController::class, 'store'])->name('pembayaran.store');

// =================== JADWAL ===================
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
Route::get('/jadwal/pending', [JadwalController::class, 'showPending'])->name('jadwal.pending');
Route::get('/jadwal/{penitipan_id}', [JadwalController::class, 'create'])->name('jadwal.create');
Route::post('/jadwal/{penitipan_id}', [JadwalController::class, 'store'])->name('jadwal.store');
// 👉 tidak perlu lagi `penitipan.jadwal`, cukup `jadwal.store`

// =================== ADMIN ===================
Route::get('/admin', function () {
    return view('admin');
})->name('admin');

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

Route::middleware(['admin.only'])->group(function () {
    Route::get('/admin/dashboard', [AuthController::class, 'showdashboard'])->name('admin.dashboard');
    route::get('/admin.kucing.destroy/{id}', [AdminKucingController::class, 'destroy'])->name('admin.kucing.destroy');

    // Pemilik
    Route::get('/admin/pemilik', [AdminController::class, 'daftarPemilik'])->name('admin.pemilik');
    Route::delete('/admin/pemilik/{email}', [AdminController::class, 'deletePemilik'])->name('admin.pemilik.destroy');

    // Kucing
    Route::resource('admin_kucing', AdminKucingController::class);

    // Pembayaran
    Route::get('/admin/pembayaran', [AdminController::class, 'pembayaran'])->name('admin.pembayaran');
    Route::post('/admin/pembayaran/mark-paid/{id}', [AdminController::class, 'markAsPaid'])->name('admin.markAsPaid');
    Route::post('/admin/pembayaran/mark-all-pending-paid', [AdminController::class, 'markAllPendingAsPaid'])->name('admin.markAllPendingAsPaid');
    Route::delete('/admin/pembayaran/{id}', [AdminController::class, 'deletePembayaran'])->name('admin.pembayaran.destroy');

    // Logout admin
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});
