<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanMutasiExport implements WithMultipleSheets
{
    public function __construct(
        private readonly Collection $mutasi,
        private readonly Collection $stokBuku
    ) {}

    public function sheets(): array
    {
        return [
            new MutasiSheetExport($this->mutasi),
            new StokBukuSheetExport($this->stokBuku),
        ];
    }
}

class MutasiSheetExport implements FromCollection, WithTitle, WithHeadings, WithMapping, WithColumnFormatting, ShouldAutoSize, WithStyles
{
    private int $rowNumber = 0;

    public function __construct(private readonly Collection $mutasi) {}

    public function title(): string
    {
        return 'Rekap Mutasi';
    }

    public function collection(): Collection
    {
        return $this->mutasi;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal & Waktu',
            'Jenis Mutasi',
            'No Faktur / Referensi',
            'ISBN',
            'Judul Buku',
            'Kategori / Rak',
            'Supplier / Jenis Keluar',
            'Jumlah (Eks)',
            'Petugas',
            'Keterangan',
        ];
    }

    public function map($row): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            Date::dateTimeToExcel($row->tanggal),
            $row->jenis_mutasi,
            $row->referensi,
            $row->isbn,
            $row->judul_buku,
            $row->kategori_rak,
            $row->pihak_terkait,
            (int) $row->jumlah,
            $row->petugas,
            $row->keterangan ?? '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => 'dd/mm/yyyy hh:mm',
            'E' => NumberFormat::FORMAT_TEXT,
            'I' => NumberFormat::FORMAT_NUMBER,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}

class StokBukuSheetExport implements FromCollection, WithTitle, WithHeadings, WithMapping, WithColumnFormatting, ShouldAutoSize, WithStyles
{
    private int $rowNumber = 0;

    public function __construct(private readonly Collection $stokBuku) {}

    public function title(): string
    {
        return 'Stok Inventaris';
    }

    public function collection(): Collection
    {
        return $this->stokBuku;
    }

    public function headings(): array
    {
        return [
            'No',
            'ISBN',
            'Judul Buku',
            'Pengarang',
            'Penerbit',
            'Kategori',
            'Kode Rak',
            'Stok Saat Ini',
            'Stok Minimum',
            'Status Stok',
            'Harga Beli (Rp)',
            'Harga Jual (Rp)',
        ];
    }

    public function map($buku): array
    {
        $this->rowNumber++;
        $status = match ($buku->cekStokMin()) {
            'habis' => 'Stok Habis',
            'menipis' => 'Stok Menipis',
            default => 'Aman',
        };

        return [
            $this->rowNumber,
            $buku->isbn,
            $buku->judul_buku,
            $buku->pengarang,
            $buku->penerbit,
            $buku->kategori?->nama_kategori ?? '-',
            $buku->kategori?->kode_rak ?? '-',
            (int) $buku->stok,
            (int) $buku->stok_minimum,
            $status,
            (float) $buku->harga_beli,
            (float) $buku->harga_jual,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_TEXT,
            'H' => NumberFormat::FORMAT_NUMBER,
            'I' => NumberFormat::FORMAT_NUMBER,
            'K' => '#,##0',
            'L' => '#,##0',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
