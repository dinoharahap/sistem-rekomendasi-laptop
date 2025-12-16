<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\GeminiChatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di bawah ini adalah route utama untuk website Smart Laptop Recommender.
| Semua halaman masih menggunakan view langsung (belum melalui controller).
|
*/


Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');



/*
|--------------------------------------------------------------------------
| Route untuk Halaman Sistem Rekomendasi Laptop
|--------------------------------------------------------------------------
| Halaman ini akan dituju ketika user menekan tombol “Mulai Rekomendasi”
| di landing page. Nanti kamu bisa ganti dengan controller jika sudah siap.
|
*/
Route::get('/rekomendasi', function () {
    return view('rekomendasi.index');
})->name('rekomendasi.index');

Route::post('/rekomendasi/hasil', [RekomendasiController::class, 'hasil'])
    ->name('rekomendasi.hasil');

Route::post('/chat-laptop', [GeminiChatController::class, 'chatlaptop'])->name('chat.laptop');


