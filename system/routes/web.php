<?php

use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\BerandaController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// auth routes

Route::controller(AuthController::class)->group(function () {
    Route::get('login', 'login')->name('login');
    Route::post('login', 'authenticate')->name('authenticate');

});


Route::prefix('admin')->group(function () {

    Route::get('beranda', [BerandaController::class, 'index'])->name('beranda');


    // Routers for Items

    Route::controller(BarangController::class)->group(function () {
        Route::get('barang', 'index')->name('barang.index');
        Route::get('barang/create', 'create')->name('barang.create');
        Route::post('barang', 'store')->name('barang.store');
        Route::get('barang/{id}', 'show')->name('barang.show');
        Route::get('barang/{id}/edit', 'edit')->name('barang.edit');
        Route::put('barang/{id}', 'update')->name('barang.update');
        Route::delete('barang/{id}', 'destroy')->name('barang.destroy');
    });


    // Routers for Transactions
    Route::controller(TransaksiController::class)->group(function () {

        Route::get('transaksi', 'index')->name('transaksi.index');
        Route::get('transaksi/create', 'create')->name('transaksi.create');
        Route::post('transaksi', 'store')->name('transaksi.store');
        Route::get('transaksi/{id}', 'show')->name('transaksi.show');
        Route::get('transaksi/report_daily/pdf', 'reportDailyPdf')->name('transaksi.report_daily_pdf');
        Route::get('transaksi/report_monthly/pdf', 'reportMonthlyPdf')->name('transaksi.report_monthly_pdf');
        Route::delete('transaksi/{id}', 'destroy')->name('transaksi.destroy');
    });


    Route::post('logout', [AuthController::class, 'logout'])->name('logout');


    Route::controller(ProfileController::class)->group(function () {
        Route::get('profile', 'index')->name('profile.index');
        Route::get('profile/{id}/edit', 'edit')->name('profile.edit');

        Route::put('profile/{id}', 'update')->name('profile.update');
    });
});
