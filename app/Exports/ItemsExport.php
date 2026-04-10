<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ItemsExport implements FromCollection, WithHeadings, WithStyles
{
    protected $items;

    public function __construct($items)
    {
        $this->items = $items;
    }

    public function collection()
    {
        return $this->items->map(function ($item) {
            return [
                optional($item->category)->name ?? '-',
                $item->name,
                $item->total,
                $item->repair && $item->repair > 0 ? $item->repair : '-',
                $item->updated_at ? $item->updated_at->format('M d, Y') : '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            ['LAPORAN DATA ITEM'], 
            
            [], 
            
            ['Category', 'Name Item', 'Total', 'Repair Total', 'Last Updated']
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:E1');

        return [
            1 => [
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER] // Opsional: bikin judul ke tengah
            ],
            
            3 => [
                'font' => ['bold' => true]
            ],
        ];
    }
}