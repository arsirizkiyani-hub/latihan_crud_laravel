<?php

use App\Http\Controllers\siswacontroller;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController02;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/coba1', function () {
    return view('halaman');
});

// Route::get('/siswa/edit/{id}',[SiswaController::class,'edit']);
// Route::post('/siswa/update',[SiswaController::class,'update']);
// Route::get('/siswa/hapus/{id}',[SiswaController::class,'hapus']);

Route::get('/siswa2', [App\Http\Controllers\SiswaController02::class, 'siswatampil2']);
Route::post('/siswa/simpan', [App\Http\Controllers\SiswaController02::class, 'simpan']);
Route::get('/siswa/tambah', [App\Http\Controllers\SiswaController02::class, 'tambah']);
Route::get('/siswa/edit/{id}', [SiswaController02::class, 'edit']);
Route::put('/siswa/update/{id}', [SiswaController02::class, 'update']);
Route::get('/siswa/hapus/{id}', [SiswaController02::class, 'hapus']);

//Routes for Petugas
Route::get('/petugas', [App\Http\Controllers\PetugasController::class, 'petugastampil']);
Route::get('/petugas/petugastambah', [App\Http\Controllers\PetugasController::class, 'petugastambah']);
Route::post('/petugas/simpan', [App\Http\Controllers\PetugasController::class, 'petugassimpan']);
Route::get('/petugas/petugasedit/{id}', [App\Http\Controllers\PetugasController::class, 'petugasedit']);
Route::put('/petugas/update/{id}', [App\Http\Controllers\PetugasController::class, 'update']);
Route::get('/petugas/hapus/{id}', [App\Http\Controllers\PetugasController::class, 'hapus']);

//Routes for Penerbit
Route::get('/penerbit', [App\Http\Controllers\PenerbitController::class, 'penerbittampil']);
Route::get('/penerbit/penerbittambah', [App\Http\Controllers\PenerbitController::class, 'penerbittambah']);
Route::post('/penerbit/simpan', [App\Http\Controllers\PenerbitController::class, 'penerbitsimpan']);
Route::get('/penerbit/penerbitedit/{id}', [App\Http\Controllers\PenerbitController::class, 'penerbitedit']);
Route::put('/penerbit/update/{id}', [App\Http\Controllers\PenerbitController::class, 'update']);
Route::get('/penerbit/hapus/{id}', [App\Http\Controllers\PenerbitController::class, 'hapus']);

//Routes for Penulis
Route::get('/penulis', [App\Http\Controllers\PenulisController::class, 'penulistampil']);
Route::get('/penulis/penulistambah', [App\Http\Controllers\PenulisController::class, 'penulistambah']);
Route::post('/penulis/simpan', [App\Http\Controllers\PenulisController::class, 'penulissimpan']);
Route::get('/penulis/penulisedit/{id}', [App\Http\Controllers\PenulisController::class, 'penulisedit']);
Route::put('/penulis/update/{id}', [App\Http\Controllers\PenulisController::class, 'update']);
Route::get('/penulis/hapus/{id}', [App\Http\Controllers\PenulisController::class, 'hapus']);

//Routes for Buku
Route::get('/buku', [App\Http\Controllers\BukuController::class, 'bukutampil']);
Route::get('/buku/bukutambah', [App\Http\Controllers\BukuController::class, 'bukutambah']);
Route::post('/buku/simpan', [App\Http\Controllers\BukuController::class, 'bukusimpan']);
Route::get('/buku/bukuedit/{id}', [App\Http\Controllers\BukuController::class, 'bukuedit']);
Route::put('/buku/update/{id}', [App\Http\Controllers\BukuController::class, 'update']);
Route::get('/buku/hapus/{id}', [App\Http\Controllers\BukuController::class, 'hapus']);

//Route for Pinjam
Route::get('/pinjam', [App\Http\Controllers\PinjamController::class, 'pinjamtampil']);
Route::get('/pinjam/tambah', [App\Http\Controllers\PinjamController::class, 'pinjamtambah']);
Route::post('/pinjam/simpan', [App\Http\Controllers\PinjamController::class, 'pinjamsimpan']);
Route::get('/pinjam/edit/{id}', [App\Http\Controllers\PinjamController::class, 'pinjamedit']);
Route::put('/pinjam/update/{id}', [App\Http\Controllers\PinjamController::class, 'update']);
Route::get('/pinjam/hapus/{id}', [App\Http\Controllers\PinjamController::class, 'hapus']);

Route::get('/guru/{nama}',[App\Http\Controllers\GuruController::class,'gurutampil']);
Route::get('/formulir',[App\Http\Controllers\GuruController::class,'formulir']);
Route::post('/formulir/proses',[App\Http\Controllers\GuruController::class,'proses']);

Route::get('/blog', [App\Http\Controllers\BlogController::class, 'home']);
Route::get('/blog/tentang', [App\Http\Controllers\BlogController::class, 'tentang']);
Route::get('/blog/kontak', [App\Http\Controllers\BlogController::class, 'kontak']);