<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MataKuliahController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/profile/{nama}/{npm}/{kelas}', [ProfileController::class, 'profile'])
    ->name('profile.show');


Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user', [UserController::class, 'store'])->name('user.store');

Route::get('/matakuliah', [MataKuliahController::class, 'index'])->name('mata_kuliah.index');
Route::get('/matakuliah/create', [MataKuliahController::class, 'create'])->name('mata_kuliah.create');
Route::post('/matakuliah', [MataKuliahController::class, 'store'])->name('mata_kuliah.store');

Route::get('/matakuliah/{uuid}/edit', [MataKuliahController::class, 'edit'])->name('mata_kuliah.edit');
Route::put('/matakuliah/{uuid}', [MataKuliahController::class, 'update'])->name('mata_kuliah.update');
Route::delete('/matakuliah/{uuid}', [MataKuliahController::class, 'destroy'])->name('mata_kuliah.destroy');
