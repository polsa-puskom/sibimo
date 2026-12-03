<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DaftarWisudawanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    private int $nomor = 0;

    public function __construct(private readonly Collection $wisudawan)
    {
    }

    public function collection(): Collection
    {
        return $this->wisudawan;
    }

    public function headings(): array
    {
        return [
            'No',
            'NIM',
            'NAMA',
            'Prodi',
            'Judul TA',
            'Tanggal Sidang',
            'Lembar Pengesahan',
            'Lembar Persetujuan',
        ];
    }

    public function map($wisudawan): array
    {
        return [
            ++$this->nomor,
            $wisudawan->nim,
            $wisudawan->nama_mahasiswa,
            $wisudawan->nama_prodi,
            $wisudawan->judul_laporan,
            $wisudawan->tanggal_sidang
                ? \Illuminate\Support\Carbon::parse($wisudawan->tanggal_sidang)->format('d/m/Y')
                : '-',
            $wisudawan->file_lembar_pengesahan ? 'Sudah diunggah' : 'Belum diunggah',
            $wisudawan->file_lembar_persetujuan ? 'Sudah diunggah' : 'Belum diunggah',
        ];
    }
}
