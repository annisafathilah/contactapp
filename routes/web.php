<?php

use Illuminate\Support\Facades\Route;

Route::get('/contacts', function () {
    return '<h1><b>Daftar Kontak</b></h1>';
});

Route::get('/contacts/create', function () {
    return '<h1><b>Tambah Kontak Baru</b></h1>';
});

Route::get('/contacts/{id}', function ($id) {
   return "<h1><b>Halaman Detail Contact dengan ID: $id</b></h1>";
});

Route::get('/companies', function () {
    return '<h1><b>Halaman Daftar Perusahaan</b></h1>';
});

Route::get('/companies/{nama}', function ($nama) {
    return "<h1><b>Profil Perusahaan: $nama</b></h1>";
});

Route::prefix('admin')->group(function () {
    Route::get('/contacts', function () {
        return '<h1><b>Halaman Admin: Daftar Contacts</b></h1>';
    });
});