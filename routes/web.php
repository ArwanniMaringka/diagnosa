<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    BasisdataController,
    DiagnosaController,
    GejalaController,
    RiwayatController,
    RuleController,
    ViewController
};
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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::post('/diagnosa/process', [DiagnosaController::class, 'process'])->name('diagnosa.process');


Route::middleware('guest')->group(function () {
    Route::get('/', [ViewController::class, 'index']);
    Route::get('/login', [ViewController::class, 'login'])->name('login');
    Route::post('/login', [ViewController::class, 'authenticate']);
});
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ViewController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [ViewController::class, 'logout'])->name('logout');
    Route::resource('diagnosa', DiagnosaController::class);
    Route::resource('gejala', GejalaController::class);
    Route::resource('rule', RuleController::class);
});

Route::get('/home', function () {
    return redirect('/dashboard');
});
