<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SignupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\ProdiController;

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

Route::get('/baru', function () {
    return view('template.boot');
});
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/signup', [SignupController::class, 'store'])->name('sign.store');
Route::get('/aktivasi', function () { return view('auth.aktivasi'); })->name('aktivasi');
Auth::routes();
Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/pie', [DashboardController::class, 'pie'])->name('admin.pie');
    Route::get('/chart', [DashboardController::class, 'chart'])->name('admin.chart');

    //super-admin-route
    Route::middleware('can:only.superadmin')->group(function () {
        Route::prefix('presensi-mhs')->group(function () {
            Route::get('/', [App\Http\Controllers\PresensiMhsController::class, 'index'])->name('super.presensi.index');
            Route::get('/show', [App\Http\Controllers\PresensiMhsController::class, 'show'])->name('super.presensi.show');
            Route::get('/detail/{id}', [App\Http\Controllers\PresensiMhsController::class, 'detail'])->name('super.presensi.detail');
            Route::get('/show-detail/{id}', [App\Http\Controllers\PresensiMhsController::class, 'tbldetail'])->name('super.presensi.tbldetail');
        });
        Route::prefix('logbook-mhs')->group(function () {
            Route::get('/', [App\Http\Controllers\LogbookController::class, 'index'])->name('super.logbook.index');
            Route::get('/show', [App\Http\Controllers\LogbookController::class, 'show'])->name('super.logbook.show');
            Route::post('/approve/{id}', [App\Http\Controllers\LogbookController::class, 'approve'])->name('super.logbook.approve');
            Route::post('/rejected/{id}', [App\Http\Controllers\LogbookController::class, 'rejected'])->name('super.logbook.rejected');
        });
        Route::prefix('universitas')->group(function () {
            Route::get('/', [App\Http\Controllers\UniversitasController::class, 'index'])->name('super.univ.index');
            Route::get('/show', [App\Http\Controllers\UniversitasController::class, 'show'])->name('super.univ.show');
            Route::post('/store', [App\Http\Controllers\UniversitasController::class, 'store'])->name('super.univ.store');
            Route::get('/edit/{id}', [App\Http\Controllers\UniversitasController::class, 'edit'])->name('super.univ.edit');
            Route::post('/update/{id}', [App\Http\Controllers\UniversitasController::class, 'update'])->name('super.univ.update');
            Route::post('/status/{id}', [App\Http\Controllers\UniversitasController::class, 'status'])->name('super.univ.status');
            Route::delete('/destroy/{id}', [App\Http\Controllers\UniversitasController::class, 'delete'])->name('super.univ.delete');
        });
        Route::prefix('fakultas')->group(function () {
            Route::get('/', [App\Http\Controllers\FakultasController::class, 'index'])->name('super.fakultas.index');
            Route::get('/show', [App\Http\Controllers\FakultasController::class, 'show'])->name('super.fakultas.show');
            Route::post('/store', [App\Http\Controllers\FakultasController::class, 'store'])->name('super.fakultas.store');
            Route::get('/edit/{id}', [App\Http\Controllers\FakultasController::class, 'edit'])->name('super.fakultas.edit');
            Route::post('/update/{id}', [App\Http\Controllers\FakultasController::class, 'update'])->name('super.fakultas.update');
            Route::post('/status/{id}', [App\Http\Controllers\FakultasController::class, 'status'])->name('super.fakultas.status');
            Route::delete('/destroy/{id}', [App\Http\Controllers\FakultasController::class, 'delete'])->name('super.fakultas.delete');
        });

        Route::prefix('prodi')->group(function () {
            Route::get('/', [App\Http\Controllers\ProdiController::class, 'index'])->name('super.prodi.index');
            Route::get('/show', [App\Http\Controllers\ProdiController::class, 'show'])->name('super.prodi.show');
            Route::post('/store', [App\Http\Controllers\ProdiController::class, 'store'])->name('super.prodi.store');
            Route::get('/edit/{id}', [App\Http\Controllers\ProdiController::class, 'edit'])->name('super.prodi.edit');
            Route::post('/update/{id}', [App\Http\Controllers\ProdiController::class, 'update'])->name('super.prodi.update');
            Route::post('/status/{id}', [App\Http\Controllers\ProdiController::class, 'status'])->name('super.prodi.status');
            Route::delete('/destroy/{id}', [App\Http\Controllers\ProdiController::class, 'delete'])->name('super.prodi.delete');
        });
        
        Route::prefix('mahasiswa')->group(function () {
            Route::get('/', [App\Http\Controllers\MahasiswaController::class, 'index'])->name('super.mhs.index');
            Route::get('/show', [App\Http\Controllers\MahasiswaController::class, 'show'])->name('super.mhs.show');
            Route::post('/store', [App\Http\Controllers\MahasiswaController::class, 'store'])->name('super.mhs.store');
            Route::get('/edit/{id}', [App\Http\Controllers\MahasiswaController::class, 'edit'])->name('super.mhs.edit');
            Route::post('/update/{id}', [App\Http\Controllers\MahasiswaController::class, 'update'])->name('super.mhs.update');
            Route::post('/status/{id}', [App\Http\Controllers\MahasiswaController::class, 'status'])->name('super.mhs.status');
        });

        Route::prefix('masa-magang')->group(function () {
            Route::get('/', [App\Http\Controllers\MasaMagangController::class, 'index'])->name('super.masa.index');
            Route::get('/show', [App\Http\Controllers\MasaMagangController::class, 'show'])->name('super.masa.show');
            Route::get('/store', [App\Http\Controllers\MasaMagangController::class, 'store'])->name('super.masa.store');
            Route::get('/edit/{id}', [App\Http\Controllers\MasaMagangController::class, 'edit'])->name('super.masa.edit');
            Route::post('/update/{id}', [App\Http\Controllers\MasaMagangController::class, 'update'])->name('super.masa.update');
            Route::post('/status/{id}', [App\Http\Controllers\MasaMagangController::class, 'status'])->name('super.masa.status');
            Route::delete('/destroy/{id}', [App\Http\Controllers\MasaMagangController::class, 'delete'])->name('super.masa.delete');
        });

        Route::prefix('pegawai')->group(function () {
            Route::get('/', [App\Http\Controllers\PegawaiController::class, 'index'])->name('super.pegawai.index');
            Route::get('/show', [App\Http\Controllers\PegawaiController::class, 'show'])->name('super.pegawai.show');
            Route::post('/store', [App\Http\Controllers\PegawaiController::class, 'store'])->name('super.pegawai.store');
            Route::get('/edit/{id}', [App\Http\Controllers\PegawaiController::class, 'edit'])->name('super.pegawai.edit');
            Route::post('/update/{id}', [App\Http\Controllers\PegawaiController::class, 'update'])->name('super.pegawai.update');
            Route::get('/detail/{id}', [App\Http\Controllers\PegawaiController::class, 'detail'])->name('super.pegawai.detail');
            Route::get('/detail-show/{id}', [App\Http\Controllers\PegawaiController::class, 'detailShow'])->name('super.pegawai.detail.show');
            Route::post('/status/{id}', [App\Http\Controllers\PegawaiController::class, 'status'])->name('super.pegawai.status');
            Route::get('/edit-spv/{id}', [App\Http\Controllers\PegawaiController::class, 'editspv'])->name('super.pegawai.status');
            Route::post('/update-spv/{id}', [App\Http\Controllers\PegawaiController::class, 'updatespv'])->name('super.pegawai.status');
       
        });
         Route::prefix('komponen')->group(function () {
            Route::get('/', [App\Http\Controllers\KomponenController::class, 'index'])->name('super.komponen.index');
            Route::get('/show', [App\Http\Controllers\KomponenController::class, 'show'])->name('super.komponen.show');
            Route::post('/store', [App\Http\Controllers\KomponenController::class, 'store'])->name('super.komponen.store');
            Route::get('/edit/{id}', [App\Http\Controllers\KomponenController::class, 'edit'])->name('super.komponen.edit');
            Route::post('/update/{id}', [App\Http\Controllers\KomponenController::class, 'update'])->name('super.komponen.update');
         });
    });

    //supervisor-route
    Route::middleware('can:only.supervisor')->group(function () {
        Route::prefix('spv-presensi-mhs')->group(function () {
            Route::get('/', [App\Http\Controllers\SpvPresensiMhsController::class, 'index'])->name('spv.presensi.index');
            Route::get('/show', [App\Http\Controllers\SpvPresensiMhsController::class, 'show'])->name('spv.presensi.show');
            Route::get('/detail/{id}', [App\Http\Controllers\SpvPresensiMhsController::class, 'view'])->name('spv.presensi.detail');
            Route::get('/show2/{id}', [App\Http\Controllers\SpvPresensiMhsController::class, 'detail'])->name('spv.presensi.show2');
        });

        Route::prefix('/spv-logbook-mhs')->group(function () {
            Route::get('/', [App\Http\Controllers\SpvLogbookController::class, 'index'])->name('spv.logbook.index');
            Route::get('/show', [App\Http\Controllers\SpvLogbookController::class, 'show'])->name('spv.logbook.show');
            Route::post('/approve/{id}', [App\Http\Controllers\SpvLogbookController::class, 'approve'])->name('spv.approve');
            Route::post('/rejected/{id}', [App\Http\Controllers\SpvLogbookController::class, 'rejected'])->name('spv.rejected');
        });

        Route::prefix('/spv-mhs-bimbingan')->group(function () {
            Route::get('/', [App\Http\Controllers\SpvMahasiswaBimbinganController::class, 'index'])->name('spv.mahasiswa.index');
            Route::get('/show', [App\Http\Controllers\SpvMahasiswaBimbinganController::class, 'show'])->name('spv.mahasiswa.show');
            Route::get('/show-detail/{id}', [App\Http\Controllers\SpvMahasiswaBimbinganController::class, 'view'])->name('spv.mahasiswa.show');
            Route::post('/update/{id}', [App\Http\Controllers\SpvMahasiswaBimbinganController::class, 'update'])->name('spv.mahasiswa.update');
            Route::post('/status/{id}', [App\Http\Controllers\SpvMahasiswaBimbinganController::class, 'status'])->name('spv.mahasiswa.status');
        });
    
        Route::prefix('/spv-nilai')->group(function () {
            Route::get('/', [App\Http\Controllers\SpvPenilaianMhsController::class, 'index'])->name('spv.nilai.index');
            Route::get('/show', [App\Http\Controllers\SpvPenilaianMhsController::class, 'show'])->name('spv.nilai.show');

            Route::prefix('/show-detail')->group(function() {
                Route::get('/{id}', [App\Http\Controllers\SpvPenilaianMhsController::class, 'view'])->name('spv.nilai.show2');
                Route::delete('/destroy/{id}', [App\Http\Controllers\SpvPenilaianMhsController::class, 'destroy'])->name('spv.nilai.destroy');
            });
            
            Route::get('/detail/{id}', [App\Http\Controllers\SpvPenilaianMhsController::class, 'detail'])->name('spv.nilai.detail');
            Route::post('/store', [App\Http\Controllers\SpvPenilaianMhsController::class, 'store'])->name('spv.nilai.store');
        });

    
        Route::prefix('tugas')->group(function () {
            Route::get('/', [TugasController::class, 'index'])->name('tugas.index');
            Route::post('/store', [TugasController::class, 'store'])->name('tugas.store');
            Route::get('/data', [TugasController::class, 'data'])->name('tugas.data');
            Route::patch('/{id}', [TugasController::class, 'update'])->name('tugas.update');
            Route::delete('/{id}', [TugasController::class, 'destroy'])->name('tugas.destroy');
        });


    });

    //mahasiswa-route
    Route::middleware('can:only.mahasiswa')->group(function () {
        Route::prefix('/dashboard')->group(function () {
            Route::get('/',[App\Http\Controllers\MhsDashboardController::class, 'index'])->name('mhs.dashboard');
            Route::post('/store',[App\Http\Controllers\MhsDashboardController::class, 'store'])->name('presensi.store');
            Route::get('/pie', [App\Http\Controllers\MhsDashboardController::class, 'pie'])->name('mhs.pie');
            Route::get('/chart', [App\Http\Controllers\MhsDashboardController::class, 'chart'])->name('mhs.chart');
        });
        Route::prefix('/logbook')->group(function () {
            Route::get('/', [App\Http\Controllers\LogbookMahasiswaController::class, 'index'])->name('log.mhs');
            Route::get('/show', [App\Http\Controllers\LogbookMahasiswaController::class, 'show'])->name('log.mhs.show');
            Route::post('/store', [App\Http\Controllers\LogbookMahasiswaController::class, 'store'])->name('log.mhs.store');
            Route::get('/edit/{id}', [App\Http\Controllers\LogbookMahasiswaController::class, 'edit'])->name('log.mhs.edit');
            Route::post('/update/{id}', [App\Http\Controllers\LogbookMahasiswaController::class, 'update'])->name('log.mhs.update');
            Route::delete('/destroy/{id}', [App\Http\Controllers\LogbookMahasiswaController::class, 'destroy'])->name('log.mhs.destroy');
            Route::get('/unduh', [App\Http\Controllers\LogbookMahasiswaController::class, 'unduh'])->name('log.mhs.show.unduh');
        });
        Route::prefix('presensi')->group(function () {
            Route::get('/', [App\Http\Controllers\PresensiController::class, 'index'])->name('mhs.presensi');
            Route::get('/view', [App\Http\Controllers\PresensiController::class, 'view'])->name('mhs.presensi.view');
            Route::get('/show/{id}', [App\Http\Controllers\PresensiController::class, 'show'])->name('mhs.presensi.show');
            Route::post('/store', [App\Http\Controllers\PresensiController::class, 'store'])->name('mhs.presensi.store'); 
             Route::get('/presensi/tugas/latest', [App\Http\Controllers\PresensiController::class, 'getTugasLatest'])->name('tugas.latest');

        });

        Route::get('/tugas/list', [TugasController::class, 'list'])->name('tugas.list');
        Route::get('/presensi/tugas/{id}', [App\Http\Controllers\PresensiController::class, 'getTugas'])->name('presensi.tugas');
        Route::post('/presensi/checkout', [App\Http\Controllers\PresensiController::class, 'checkout'])->name('presensi.checkout');
      

        Route::prefix('profile')->group(function () {
            Route::get('/{id}', [App\Http\Controllers\ProfileController::class, 'index'])->name('mhs.profile');
            Route::get('/edit/{id}', [App\Http\Controllers\ProfileController::class, 'edit'])->name('mhs.profile');
            Route::post('/update/{id}', [App\Http\Controllers\ProfileController::class, 'update'])->name('mhs.update');
            Route::post('/spv/{id}', [App\Http\Controllers\ProfileController::class, 'pilihspv'])->name('mhs.pilihspv');
        });

        Route::prefix('nilai')->group(function () {
            Route::get('/{id}', [App\Http\Controllers\NilaiMahasiswaController::class, 'index'])->name('mhs.nilai.index');
            Route::get('/show/{id}', [App\Http\Controllers\NilaiMahasiswaController::class, 'show'])->name('mhs.nilai.show');
        });
        Route::prefix('tugasku')->group(function () {
            Route::get('/', [TugasController::class, 'tugasku'])->name('tugasku.index');
            Route::get('/tugasku', [TugasController::class, 'tugasku'])->name('tugas.tugasku'); // 👈 
            Route::get('/data', [TugasController::class, 'data1'])->name('tugas.data1');
            Route::patch('/{id}', [TugasController::class, 'update'])->name('tugas.update'); 
        });

    });

    Route::get('/rekap-magang', [ProdiController::class, 'rekapMagang'])->name('rekap.magang');
});

