<?php

namespace App\Exports;

use App\Models\Siswa;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class KunjunganExport implements FromCollection
{
    public function collection(): Collection
    {
        return Siswa::all();
    }
}
