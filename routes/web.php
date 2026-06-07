<?php

use App\Http\Controllers\indexController;
use App\Http\Controllers\makanOlahanController;
use App\Http\Controllers\pertanianController;
use App\Http\Controllers\peternakanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\umkmController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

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

Route::get('/login', function () {
    return view('auth.login');
});
Route::get('/', function () {
    return view('landing2');
});

Route::get('/dashboard', [indexController::class,'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashboard-makanan-olahan', [indexController::class,'makananolahan'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashboard-pertanian', [indexController::class,'pertanian'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashboard-peternakan', [indexController::class,'peternakan'])->middleware(['auth', 'verified'])->name('dashboard');


Route::get('pengguna', [UserController::class, 'index'])->name('user-list.index');
Route::put('approve-pengguna/{id}', [UserController::class, 'update'])->name('user-approve');

Route::resource('umkm', UmkmController::class)->middleware(['auth']);
Route::middleware('auth')->prefix('manageUmkm')->group(function(){
    Route::get('/MakananOlahan/{id}',[makanOlahanController::class, 'index'])->name('makananOlahan')->middleware('hak_akses_penjualan_pengguna');
    
    Route::post('/MakananOlahan/{id}/produk',[makanOlahanController::class, 'addProduct'])->name('makananOlahan.addProduct');
    Route::put('/MakananOlahan/{id}/produk',[makanOlahanController::class, 'editProduct'])->name('makananOlahan.editProduct');
    Route::post('/MakananOlahan/{id}/sale',[makanOlahanController::class, 'addSale'])->name('makananOlahan.addSale');
    Route::put('/MakananOlahan/{id}/sale',[makanOlahanController::class, 'editProductPenjualan'])->name('makananOlahan.editProductPenjualan');
    Route::delete('/MakananOlahan/{id}/sale/{sale}', [makanOlahanController::class, 'destroySale'])
    ->name('makananOlahan.destroySale');
    Route::delete('/MakananOlahan/{id}/sale', [makanOlahanController::class, 'destroyProduct'])
    ->name('makananOlahan.destroyProduct');

    Route::get('/Pertanian/{id}',[pertanianController::class, 'index'])->name('Pertanian')->middleware('hak_akses_penjualan_pengguna');

    Route::post('/Pertanian/{id}/produk',[pertanianController::class, 'addProduct'])->name('Pertanian.addProduct');
    Route::delete('/Pertanian/produk/{produk}',[pertanianController::class, 'deleteProduct'])->name('Pertanian.deleteProduct');
    Route::put('/Pertanian/{id}/produk',[pertanianController::class, 'editProduct'])->name('Pertanian.editProduct');
    Route::post('/Pertanian/{id}/gagal',[pertanianController::class, 'addGagal'])->name('Pertanian.addGagal');
    Route::delete('/Pertanian/gagal{gagal}',[pertanianController::class, 'deleteGagal'])->name('Pertanian.deleteGagal');
    Route::post('/Pertanian/{id}/sukses',[pertanianController::class, 'addSukses'])->name('Pertanian.addSukses');
    Route::delete('/Pertanian/sukses/{sukses}',[pertanianController::class, 'deleteSukses'])->name('Pertanian.deleteSukses');
    Route::post('/Pertanian/{id}/sale',[pertanianController::class, 'addSale'])->name('Pertanian.addSale');
    Route::delete('/Pertanian/sale/{sale}',[pertanianController::class, 'deleteSale'])->name('Pertanian.deleteSale');
    
    Route::put('/Pertanian/{id}/gagal',[pertanianController::class, 'editDataGagalPanen'])->name('Pertanian.editDataGagalPanen');
    Route::put('/Pertanian/{id}/sukses',[pertanianController::class, 'editDataSuksesPanen'])->name('Pertanian.editDataSuksesPanen');
    Route::put('/Pertanian/{id}/penjualan',[pertanianController::class, 'editDataPenjualan'])->name('Pertanian.editDataPenjualan');


    Route::get('/Peternakan/{id}',[peternakanController::class, 'index'])->name('Peternakan')->middleware('hak_akses_penjualan_pengguna');

    Route::post('/Peternakan/{id}/produk',[peternakanController::class, 'addProduct'])->name('Peternakan.addProduct');
    Route::put('/Peternakan/{id}/produk',[peternakanController::class, 'editProduct'])->name('Peternakan.editProduct');
    Route::delete('/Peternakan/produk/{produk}',[peternakanController::class, 'deleteProduct'])->name('Peternakan.deleteProduct');
    Route::post('/Peternakan/{id}/gagal',[peternakanController::class, 'addGagal'])->name('Peternakan.addGagal');
    Route::delete('/Peternakan/gagal/{gagal}',[peternakanController::class, 'deleteGagal'])->name('Peternakan.deleteGagal');
    Route::post('/Peternakan/{id}/sukses',[peternakanController::class, 'addSukses'])->name('Peternakan.addSukses');
    Route::delete('/Peternakan/sukses/{sukses}',[peternakanController::class, 'deleteSukses'])->name('Peternakan.deleteSukses');
    Route::post('/Peternakan/{id}/gagalT',[peternakanController::class, 'addGagalT'])->name('Peternakan.addGagalT');
    Route::delete('/Peternakan/gagalT/{gagalT}',[peternakanController::class, 'deleteGagalT'])->name('Peternakan.deleteGagalT');
    Route::post('/Peternakan/{id}/suksesT',[peternakanController::class, 'addSuksesT'])->name('Peternakan.addSuksesT');
    Route::delete('/Peternakan/suksesT/{suksesT}',[peternakanController::class, 'deleteSuksesT'])->name('Peternakan.deleteSuksesT');
    Route::post('/Peternakan/{id}/sale',[peternakanController::class, 'addSale'])->name('Peternakan.addSale');
    Route::delete('/Peternakan/sale/{sale}',[peternakanController::class, 'deleteSale'])->name('Peternakan.deleteSale');

    Route::put('/Peternakan/{id}/gagal',[peternakanController::class, 'editDataGagalPanen'])->name('Peternakan.editDataGagalPanen');
    Route::put('/Peternakan/{id}/sukses',[peternakanController::class, 'editDataSuksesPanen'])->name('Peternakan.editDataSuksesPanen');
    Route::put('/Peternakan/{id}/gagal-panen-telur',[peternakanController::class, 'editDataGagalPanenTelur'])->name('Peternakan.editDataGagalPanenTelur');
    Route::put('/Peternakan/{id}/sukses-panen-telur',[peternakanController::class, 'editDataSuksesPanenTelur'])->name('Peternakan.editDataSuksesPanenTelur');
    Route::put('/Peternakan/{id}/penjualan',[peternakanController::class, 'editDataPenjualan'])->name('Peternakan.editDataPenjualan');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/umkm-export', [umkmController::class, 'export'])->name('umkm.export');


require __DIR__.'/auth.php';
