<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoriController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UmumController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [UmumController::class, 'index'])->name('umum');
Route::get('/welcome', [LoginController::class, 'index'])->name('welcome');
Route::post('/logins', [LoginController::class, 'authanticate']);
Route::get('/register', [LoginController::class, 'register'])->name('register');
Route::post('/registers', [LoginController::class, 'store']);
Route::get('/logout', [LoginController::class, 'logout'])->middleware('checkRole:Admin,Petugas')->name('logout');
Route::resource('/kunjungan', KunjunganController::class);

Route::middleware(['auth'])->group(function(){
Route::resource('/Dashboard', DashboardController::class)->middleware('checkRole:Admin,Petugas');
Route::get('/api/kunjungan-perbulan', [DashboardController::class, 'getKunjunganPerBulan'])->name('kunjungan.perbulan');
Route::resource('/databuku', BukuController::class)->middleware('checkRole:Admin');
Route::resource('/datapeminjaman', PeminjamanController::class)->middleware('checkRole:Admin');
Route::post('/datapeminjaman/{id}/complete', [PeminjamanController::class, 'complete'])->name('datapeminjaman.complete');
Route::get('/datapeminjaman/histori', [PeminjamanController::class, 'histori'])->name('datapeminjaman.histori');
Route::post('/datapeminjaman/{id}/selesai', [PeminjamanController::class, 'markAsReturned'])->name('datapeminjaman.markAsReturned');
Route::resource('/histori', HistoriController::class)->middleware('checkRole:Admin');
Route::resource('/databerita', BeritaController::class)->middleware('checkRole:Admin');
});