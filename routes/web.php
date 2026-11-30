<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/profil', 'pages.profile')->name('pages.profile');
Route::view('/struktur', 'pages.structures')->name('pages.structures');
Route::view('/layanan', 'services.index')->name('services.index');
Route::view('/potensi', 'potentials.index')->name('potentials.index');
Route::view('/apbdes', 'transparency.apbdes')->name('transparency.apbdes');
Route::view('/statistik', 'transparency.stats')->name('transparency.stats');
Route::view('/galeri', 'galleries.index')->name('galleries.index');
Route::view('/pengaduan', 'complaints.index')->name('complaints.index');
Route::view('/admin', 'auth.login')->name('login');