<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RekapUjianSidangExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    private int $nomor = 0;

    public function __construct(private readonly Collection $dosenList)
    {
    }

    public function collection(): Collection
    {
        return $this->dosenList;
    }

    public function headings(): array
    {
        return ['No', 'Nama Dosen', 'Pembimbing', 'Penguji', 'Ketua Sidang'];
    }

    public function map($dosen): array
    {
        return [
            ++$this->nomor,
            $dosen->nama,
            $dosen->jumlah_pembimbing,
            $dosen->jumlah_penguji,
            $dosen->jumlah_ketua,
        ];
    }
}
