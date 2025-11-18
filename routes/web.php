<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/infografis', [PageController::class, 'infografis'])->name('infografis');
Route::get('/berita', [PageController::class, 'berita'])->name('berita');
Route::get('/bantuan', [PageController::class, 'bantuan'])->name('bantuan');
Route::get('/panduan', [PageController::class, 'panduan'])->name('panduan');
Route::get('/aksesibilitas', [PageController::class, 'aksesibilitas'])->name('aksesibilitas');
Route::get('/tutorial/{step}', [PageController::class, 'tutorial'])->name('tutorial');
