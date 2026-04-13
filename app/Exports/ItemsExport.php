<?php

namespace App\Exports;

use App\Models\Items;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ItemsExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithCustomStartCell,
    WithEvents
{
    public function collection()
    {
        return Items::with('category')->get();
    }

    // mulai dari baris ke-3
    public function startCell(): string
    {
        return 'A3';
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Category',
            'Total',
            'Available',
            'Broken',
            'Lending Total',
            'Created At',
        ];
    }

    public function map($item): array
    {
        return [
            $item->id,
            $item->name,
            $item->category?->name,
            $item->total,
            $item->available,
            $item->repair,
            $item->lending_total,
            $item->created_at->format('d-m-Y'),
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function($event) {

                // Judul
                $event->sheet->setCellValue('A1', 'Data Items');

                // Style
                $event->sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

                // Merge cell (A sampai H karena 8 kolom)
                $event->sheet->mergeCells('A1:H1');

                // Info export
                $event->sheet->setCellValue('A2', 'Exported at: ' . now()->format('d-m-Y H:i'));
            },
        ];
    }
}
