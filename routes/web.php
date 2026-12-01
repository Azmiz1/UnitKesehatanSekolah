<?php

use App\Exports\KunjunganExport;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('kunjungan/export-pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.export-pdf');

Route::get('kunjungan/export-excel', function (Request $request) {

    return Excel::download(
        new KunjunganExport(
            $request->input('cari'),
            $request->input('tanggal')
        ),
        'laporan-kunjungan.xlsx'
    );

})->name('kunjungan.export-excel');

Route::resource('siswa', SiswaController::class)->except('show')->parameters(['siswa' => 'siswa']);
Route::resource('obat', ObatController::class)->except('show')->parameters(['obat' => 'obat']);
Route::resource('kunjungan', KunjunganController::class)->except('show')->parameters(['kunjungan' => 'kunjungan']);
