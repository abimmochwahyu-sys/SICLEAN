<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\JurusanController;

Route::get('/template', function () {
    return view('index');
});


// Route::get('dataguru',function(){
//     return view('master.dataguru');
// });

    Route::get('/dataguru', [GuruController::class, 'index']);
    Route::get('/datasiswa', [SiswaController::class, 'index']);
    Route::get('/datakelas', [KelasController::class, 'index']);
    Route::get('/datamapel', [MapelController::class, 'index']);
    Route::get('/datajurusan', [JurusanController::class, 'index']);


Route::prefix('admin')->group(function () {
    Route::get('/index', [AdminController::class, 'index']);
    Route::get('/users', [AdminController::class, 'users']);
});

Route::prefix('users')->group(function () {
    Route::get('/index', [UsersController::class, 'index']);
    Route::get('/create', [UsersController::class, 'create']);
});

Route::get('/datasiswa', [SiswaController::class, 'index']);


Route::resource('siswa', SiswaController::class);




// Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
// Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
// Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');


// Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
// Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');



