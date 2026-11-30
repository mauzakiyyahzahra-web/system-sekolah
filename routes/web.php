<?php

use App\Http\Controllers\Admin\BerandaController as AdminBerandaController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\JadwalPelajaranController;
use App\Http\Controllers\Admin\KalenderController as AdminKalenderController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\LaporanAbsensiController;
use App\Http\Controllers\Admin\PengajuanIzinController as AdminPengajuanIzinController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\Guru\AbsensiController;
use App\Http\Controllers\Guru\BerandaController as GuruBerandaController;
use App\Http\Controllers\Guru\JadwalPerkelasController;
use App\Http\Controllers\Guru\JadwalSayaController;
use App\Http\Controllers\Guru\KalenderController as GuruKalenderController;
use App\Http\Controllers\Guru\PengajuanIzinController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes(['register' => false]);

Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');

Route::middleware(['auth', 'isGuru'])->prefix('guru')->name('guru.')->group(function (): void {
    Route::get('/beranda', [GuruBerandaController::class, 'index'])->name('beranda');
    Route::get('/kalender', [GuruKalenderController::class, 'index'])->name('kalender.daftar');
    Route::get('/jadwal-perkelas', [JadwalPerkelasController::class, 'index'])->name('jadwal-perkelas.daftar');
    Route::get('/jadwal-saya', [JadwalSayaController::class, 'index'])->name('jadwal-saya.daftar');
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.daftar');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.simpan');
    Route::get('/izin', [PengajuanIzinController::class, 'index'])->name('izin.daftar');
    Route::post('/izin', [PengajuanIzinController::class, 'store'])->name('izin.simpan');
});

Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/beranda', [AdminBerandaController::class, 'index'])->name('beranda');

    Route::get('/jadwal-pelajaran', [JadwalPelajaranController::class, 'index'])->name('jadwal.daftar');
    Route::get('/jadwal-pelajaran/buat', [JadwalPelajaranController::class, 'create'])->name('jadwal.buat');
    Route::post('/jadwal-pelajaran', [JadwalPelajaranController::class, 'store'])->name('jadwal.simpan');
    Route::get('/jadwal-pelajaran/{jadwal}/ubah', [JadwalPelajaranController::class, 'edit'])->name('jadwal.ubah');
    Route::put('/jadwal-pelajaran/{jadwal}', [JadwalPelajaranController::class, 'update'])->name('jadwal.perbarui');
    Route::delete('/jadwal-pelajaran/{jadwal}', [JadwalPelajaranController::class, 'destroy'])->name('jadwal.hapus');
    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.daftar');
    Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.simpan');
    Route::get('/kelas/{kelas}/ubah', [KelasController::class, 'edit'])->name('kelas.ubah');
    Route::put('/kelas/{kelas}', [KelasController::class, 'update'])->name('kelas.perbarui');
    Route::get('/guru', [GuruController::class, 'index'])->name('guru.daftar');
    Route::get('/guru/ekspor', [GuruController::class, 'export'])->name('guru.ekspor');
    Route::get('/guru/buat', [GuruController::class, 'create'])->name('guru.buat');
    Route::post('/guru', [GuruController::class, 'store'])->name('guru.simpan');
    Route::get('/guru/{guru}/ubah', [GuruController::class, 'edit'])->name('guru.ubah');
    Route::match(['put', 'patch'], '/guru/{guru}', [GuruController::class, 'update'])->name('guru.perbarui');
    Route::delete('/guru/{guru}', [GuruController::class, 'destroy'])->name('guru.hapus');
    Route::get('/guru-terhapus', [GuruController::class, 'trash'])->name('guru.terhapus');
    Route::patch('/guru-terhapus/{id}/pulihkan', [GuruController::class, 'restore'])->name('guru.pulihkan');

    Route::get('/izin', [AdminPengajuanIzinController::class, 'index'])->name('izin.daftar');
    Route::patch('/izin/{pengajuanIzin}', [AdminPengajuanIzinController::class, 'update'])->name('izin.perbarui');
    Route::get('/kalender', [AdminKalenderController::class, 'index'])->name('kalender.daftar');
    Route::post('/kalender', [AdminKalenderController::class, 'store'])->name('kalender.simpan');
    Route::get('/laporan/absensi', [LaporanAbsensiController::class, 'index'])->name('laporan.absensi.daftar');
    Route::get('/laporan/absensi/ekspor', [LaporanAbsensiController::class, 'export'])->name('laporan.absensi.ekspor');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.ubah');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.perbarui');
    Route::post('/notifikasi/{notification}/buka', [NotifikasiController::class, 'open'])->name('notifikasi.buka');
    Route::post('/notifikasi/dibaca', [NotifikasiController::class, 'readAll'])->name('notifikasi.dibaca');
});
