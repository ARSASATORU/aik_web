<?php // Tag pembuka PHP untuk memulai program.

use Illuminate\Support\Facades\Route; // Mengimpor facade Route dari Laravel untuk mengatur URL routing.
use App\Http\Controllers\HomeController; // Mengimpor HomeController untuk memetakan request URL ke fungsinya.

Route::get('/', [HomeController::class, 'index'])->name('home'); // Mengarahkan URL utama '/' ke fungsi index di HomeController.
Route::get('/tata-cara-sholat', [HomeController::class, 'guide'])->name('guide'); // Mengarahkan URL '/tata-cara-sholat' ke fungsi guide di HomeController.
Route::get('/video-stream', [HomeController::class, 'streamVideo'])->name('video.stream'); // Mengarahkan URL '/video-stream' ke fungsi streamVideo di HomeController untuk video streaming Partial Content.

