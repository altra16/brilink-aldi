<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\JenistransaksiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login_proses', [AuthController::class, 'login']);
Route::get('/daftar', [AuthController::class, 'daftar']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/data-transaksi/{year}', [DashboardController::class, 'getMonthlyTransactions']);

    // Rute untuk menampilkan semua transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index']);
    // Rute untuk menampilkan semua transaksi
    Route::get('/create', [TransaksiController::class, 'create']);
    // Rute untuk menampilkan semua transaksi
    Route::get('/edit/{id}', [TransaksiController::class, 'edit']);
    // Rute untuk menyimpan transaksi baru
    Route::post('/transaksi', [TransaksiController::class, 'store']);
    // Rute untuk menampilkan transaksi berdasarkan ID
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show']);
    // Rute untuk mengupdate transaksi
    Route::put('/update/{id}', [TransaksiController::class, 'update']);
    // Rute untuk menghapus transaksi
    Route::delete('/transaksi_hapus/{id}', [TransaksiController::class, 'destroy']);
    //menampilkan form saldo awal
    Route::get('/form_saldo_awal', [TransaksiController::class, 'showSetSaldoAwalForm'])->name('set-saldo-awal');
    //menambah saldo awal
    Route::post('/transaksi/set-saldo-awal', [TransaksiController::class, 'setSaldoAwal']);
    //menampilkan halaman edit saldo awal
    Route::get('/edit_saldo_awal', [TransaksiController::class, 'editSaldoAwalForm'])->name('edit-saldo-awal');
    //edit saldo awal
    Route::post('/transaksi/update-saldo-awal', [TransaksiController::class, 'updateSaldoAwal'])->name('update-saldo-awal');
    
    Route::get('/jenis', [JenistransaksiController::class, 'index'])->name('jenis.data');
    Route::post('/jenis', [JenistransaksiController::class, 'store'])->name('jenis.store');
    Route::put('/jenis/{id}', [JenistransaksiController::class, 'update'])->name('jenis.update');
    Route::delete('/jenis/{id}', [JenistransaksiController::class, 'destroy'])->name('jenis.destroy');
    
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.data');
    Route::get('/riwayat/filter', [RiwayatController::class, 'index' ])->name('riwayat.filter');
    Route::get('/riwayat/export', [RiwayatController::class, 'export'])->name('riwayat.export');
    Route::get('/riwayat/export-pdf', [RiwayatController::class, 'exportPdf'])->name('riwayat.export-pdf');
});





