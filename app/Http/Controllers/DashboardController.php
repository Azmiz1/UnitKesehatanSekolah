<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'jumlahSiswa' => Siswa::count(),
            'jumlahObat' => Obat::count(),
            'jumlahKunjungan' => Kunjungan::count(),
            'kunjunganHariIni' => Kunjungan::whereDate('tanggal_kunjungan', today())->count(),
            'kunjunganTerbaru' => Kunjungan::with(['siswa', 'obat'])
                ->latest('tanggal_kunjungan')
                ->latest('id')
                ->take(5)
                ->get(),
        ]);
    }
}
