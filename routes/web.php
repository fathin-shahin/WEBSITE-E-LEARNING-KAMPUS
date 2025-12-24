<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\FakultasController;
use App\Http\Controllers\Admin\ProgramStudiController;

use App\Http\Controllers\Mahasiswa\KrsController;
use App\Http\Controllers\Mahasiswa\ProfileController;

// Diberi alias karena nama class sama seperti milik mhs
use App\Http\Controllers\ProfileController as AdminProfileController;
// Redirect root to login
Route::get('/', function () {
    return redirect('/login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected dashboard routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard/admin', function () {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }
        return view('dashboard.admin');
    })->name('dashboard.admin');

    Route::get('/dashboard/mahasiswa', function () {
        if (Auth::user()->role !== 'mahasiswa') {
            abort(403);
        }
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;
        
        $ipkHistory = [];
        if ($mahasiswa) {
            $ipkHistory = $mahasiswa->ipkHistory()
                ->orderBy('semester', 'asc')
                ->get();
        }

        return view('dashboard.mahasiswa', compact('ipkHistory'));
    })->name('dashboard.mahasiswa');

    Route::get('/dashboard/dosen', function () {
        if (Auth::user()->role !== 'dosen') {
            abort(403);
        }
        return view('dashboard.dosen');
    })->name('dashboard.dosen');

    // Profile routes
    Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/avatar', [AdminProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [AdminProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
});

// Mahasiswa Routes
Route::middleware(['auth', 'mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    // KRS
    Route::get('krs', [KrsController::class, 'index'])->name('krs.index');
    Route::get('krs/create', [KrsController::class, 'create'])->name('krs.create');
    Route::post('krs', [KrsController::class, 'store'])->name('krs.store');
    Route::delete('krs/{id}', [KrsController::class, 'destroy'])->name('krs.destroy');

    // Profile
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
});

// Admin routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('mata-kuliah/export/excel', [MataKuliahController::class, 'exportExcel'])->name('mata-kuliah.export.excel');
    Route::get('mata-kuliah/export/pdf', [MataKuliahController::class, 'exportPdf'])->name('mata-kuliah.export.pdf');
    
    Route::get('mahasiswa/export/excel', [MahasiswaController::class, 'exportExcel'])->name('mahasiswa.export.excel');
    Route::get('mahasiswa/export/pdf', [MahasiswaController::class, 'exportPdf'])->name('mahasiswa.export.pdf');
    Route::get('dosen/export/excel', [DosenController::class, 'exportExcel'])->name('dosen.export.excel');
    Route::get('dosen/export/pdf', [DosenController::class, 'exportPdf'])->name('dosen.export.pdf');
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::get('mahasiswa/{id}/ijazah', [MahasiswaController::class, 'downloadIjazah'])->name('mahasiswa.ijazah.download');
    Route::delete('mahasiswa/{id}/ijazah', [MahasiswaController::class, 'deleteIjazah'])->name('mahasiswa.ijazah.delete');
    Route::post('mahasiswa/{id}/health-record', [MahasiswaController::class, 'updateHealthRecord'])->name('mahasiswa.health-record.update');
    Route::post('mahasiswa/{id}/ipk', [MahasiswaController::class, 'storeIpk'])->name('mahasiswa.ipk.store');
    Route::delete('mahasiswa/ipk/{id}', [MahasiswaController::class, 'destroyIpk'])->name('mahasiswa.ipk.destroy');
    Route::post('mahasiswa/{id}/medical', [MahasiswaController::class, 'storeMedical'])->name('mahasiswa.medical.store');
    Route::delete('mahasiswa/medical/{id}', [MahasiswaController::class, 'destroyMedical'])->name('mahasiswa.medical.destroy');
    Route::resource('dosen', DosenController::class);
    Route::resource('mata-kuliah', MataKuliahController::class);
    Route::resource('kelas', KelasController::class);
    
    // Master Data
    Route::resource('fakultas', FakultasController::class);
    Route::resource('program-studi', ProgramStudiController::class);
});
