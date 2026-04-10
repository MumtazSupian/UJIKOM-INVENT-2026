<?php

namespace App\Exports;

use App\Models\Lending;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LendingsExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Lending::with('item', 'user')->orderByDesc('id')->get()->map(function ($lend) {
            return [
                $lend->item->name ?? '-',
                $lend->total,
                $lend->name,
                $lend->ket,
                $lend->created_at ? $lend->created_at->format('d F Y, H:i') : '-',
                $lend->returned_at ? $lend->returned_at->format('d F Y, H:i') : '-',
                $lend->user->name ?? 'operator',
            ];
        });
    }

    public function headings(): array
    {
        return [
            ['LAPORAN PEMINJAMAN BARANG'],
            
            [],
            
            ['Item', 'Total', 'Name', 'Ket', 'Date', 'Return Date', 'Edited By']
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:G1');

        return [
            1 => [
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
            ],
            
            3 => [
                'font' => ['bold' => true]
            ],
        ];
    }
}