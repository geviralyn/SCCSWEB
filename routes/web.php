<?php

use App\Http\Controllers\guruController;
use App\Http\Controllers\siswaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route khusus untuk role "siswa"
Route::group(['middleware' => ['auth', 'role:siswa']], function () {
// Route::get('/siswa/index', [SiswaController::class, 'index'])->name('siswa.index');
Route::resource('siswa', SiswaController::class);
Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');

// Tambahkan route lain khusus siswa di sini
});

// Route khusus untuk role "guru"
Route::group(['middleware' => ['auth', 'role:guru']], function () {
// Route::get('/guru/index', [GuruController::class, 'index'])->name('guru.index');
// Tambahkan route lain khusus guru di sini
Route::resource('guru', GuruController::class);
// Route::put('/guru/{id}', [GuruController::class, 'update'])->name('guru.update');

});





require __DIR__.'/auth.php';
