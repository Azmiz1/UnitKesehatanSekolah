<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $obat = Obat::query()
            ->when($request->cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama_obat', 'like', "%{$cari}%")
                        ->orWhere('kategori', 'like', "%{$cari}%")
                        ->orWhere('satuan', 'like', "%{$cari}%");
                });
            })
            ->orderBy('nama_obat')
            ->get();

        return view('obat.index', compact('obat'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        Obat::create($this->validasi($request));

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $obat->update($this->validasi($request));

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diubah.');
    }

    public function destroy(Obat $obat)
    {
        if ($obat->kunjungan()->exists()) {
            return back()->with('error', 'Obat tidak bisa dihapus karena sudah dipakai pada data kunjungan.');
        }

        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_obat' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'jumlah_stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:20'],
            'tanggal_kadaluarsa' => ['nullable', 'date'],
        ]);
    }
}
