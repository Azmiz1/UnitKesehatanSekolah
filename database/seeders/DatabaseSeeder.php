<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ahmad = Siswa::create([
            'nama' => 'ahmad fauzan',
            'kelas' => 'XI',
            'jurusan' => 'pplg 1',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '085166036318',
        ]);

        Siswa::create([
            'nama' => 'Rizky pratama',
            'kelas' => 'XI',
            'jurusan' => 'PPLG 2',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081223346789',
        ]);

        Siswa::create([
            'nama' => 'dinda putri',
            'kelas' => 'XI',
            'jurusan' => 'PPLG 1',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => '081234567989',
        ]);

        $paracetamol = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 50,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        $antasida = Obat::create([
            'nama_obat' => 'Metil',
            'kategori' => 'Obat radang tenggorokan',
            'jumlah_stok' => 30,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        Obat::create([
            'nama_obat' => 'Plester terluka',
            'kategori' => 'Perlengkapan',
            'jumlah_stok' => 100,
            'satuan' => 'pcs',
            'tanggal_kadaluarsa' => null,
        ]);

    }
}
