<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController; // Wajib di-import

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route utama yang mengarah ke login
Route::get('/', function () {
    return redirect()->route('login');
});


// Route yang dilindungi (hanya bisa diakses setelah login)
Route::middleware(['auth', 'verified'])->group(function () {

   
    Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');

});


require __DIR__ . '/auth.php';