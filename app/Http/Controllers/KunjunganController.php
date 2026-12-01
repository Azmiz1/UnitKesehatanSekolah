<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $kunjungan = Kunjungan::with(['siswa', 'obat'])
            ->when($request->cari, function ($query, $cari) {
                $query->whereHas('siswa', fn ($q) => $q->where('nama', 'like', "%{$cari}%"));
            })
            ->when($request->tanggal, fn ($query, $tanggal) => $query->whereDate('tanggal_kunjungan', $tanggal))
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->get();

        return view('kunjungan.index', compact('kunjungan'));
    }

    public function create()
    {
        return view('kunjungan.create', [
            'siswa' => Siswa::orderBy('nama')->get(),
            'obat' => Obat::orderBy('nama_obat')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            $this->kurangiStok($data['obat_id'], $data['jumlah_obat']);
            Kunjungan::create($data);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        return view('kunjungan.edit', [
            'kunjungan' => $kunjungan,
            'siswa' => Siswa::orderBy('nama')->get(),
            'obat' => Obat::orderBy('nama_obat')->get(),
        ]);
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data, $kunjungan) {
            Obat::whereKey($kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);
            $this->kurangiStok($data['obat_id'], $data['jumlah_obat']);
            $kunjungan->update($data);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil diubah.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            Obat::whereKey($kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);
            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan dihapus dan stok dikembalikan.');
    }

    public function exportPdf(Request $request)
    {
        $kunjungan = Kunjungan::with(['siswa', 'obat'])
            ->when($request->string('cari')->toString(), function ($query, $cari) {
                $query->whereHas('siswa', fn ($q) => $q->where('nama', 'like', "%{$cari}%"));
            })
            ->when($request->string('tanggal')->toString(), function ($query, $tanggal) {
                $query->whereDate('tanggal_kunjungan', $tanggal);
            })
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->get();

        $pdf = Pdf::loadView('kunjungan.pdf', compact('kunjungan'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kunjungan.pdf');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'obat_id' => ['required', 'exists:obat,id'],
            'tanggal_kunjungan' => ['required', 'date', 'before_or_equal:today'],
            'keluhan' => ['required', 'string', 'max:500'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
        ], [
            'tanggal_kunjungan.before_or_equal' => 'Tanggal kunjungan tidak boleh lebih dari hari ini.',
        ]);
    }

    private function kurangiStok(int|string $obatId, int|string $jumlah): void
    {
        $obat = Obat::lockForUpdate()->findOrFail($obatId);

        if ($obat->jumlah_stok < $jumlah) {
            throw ValidationException::withMessages([
                'jumlah_obat' => "Stok {$obat->nama_obat} tidak cukup. Sisa stok: {$obat->jumlah_stok}.",
            ]);
        }

        $obat->decrement('jumlah_stok', (int) $jumlah);
    }
}
