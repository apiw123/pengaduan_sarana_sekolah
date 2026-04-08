<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AdminController;

// DEFAULT → ADMIN
Route::get('/', function(){
    if(!session('login')) return redirect('/login');

    if(session('role') == 'admin'){
        return redirect('/admin');
    }else{
        return redirect('/siswa');
    }
});

// SISWA
Route::get('/siswa', function () {
    return view('siswa.dashboard');
});

// KATEGORI
Route::get('/kategori', [KategoriController::class,'index']);
Route::post('/kategori', [KategoriController::class,'store']);
Route::get('/kategori/delete/{id}', [KategoriController::class,'delete']);

// ASPIRASI
Route::get('/kirim', [AspirasiController::class,'create']);
Route::post('/kirim', [AspirasiController::class,'store']);
Route::get('/histori', [AspirasiController::class,'histori']);

// ADMIN
Route::get('/admin', [AdminController::class,'index']);
Route::get('/status/{id}', [AdminController::class,'status']);
Route::get('/detail/{id}', [AdminController::class,'detail']);

// FEEDBACK
Route::get('/feedback/{id}', [AdminController::class,'formFeedback']);
Route::post('/feedback', [AdminController::class,'kirimFeedback']);

Route::get('/kategori/edit/{id}', [KategoriController::class,'edit']);
Route::post('/kategori/update/{id}', [KategoriController::class,'update']);

use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class,'login']);
Route::post('/login', [AuthController::class,'prosesLogin']);
Route::get('/logout', [AuthController::class,'logout']);

Route::get('/kategori/tambah', [KategoriController::class, 'create']);