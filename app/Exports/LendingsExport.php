<?php

namespace App\Exports;

use App\Models\Lendings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class LendingsExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithCustomStartCell,
    WithEvents
{
    public function collection()
    {
        return Lendings::with('item')->get();
    }

    // 👇 mulai table dari baris ke-3
    public function startCell(): string
    {
        return 'A3';
    }

    public function headings(): array
    {
        return [
            'ID',
            'Item Name',
            'Total',
            'Borrower Name',
            'Note',
            'Date',
            'Returned',
            'Status',
            'Edited By',
        ];
    }

    public function map($lending): array
    {
        return [
            $lending->id,
            $lending->item?->name,
            $lending->total,
            $lending->name,
            $lending->ket,
            \Carbon\Carbon::parse($lending->date)->format('d-m-Y'),

            $lending->returned
                ? \Carbon\Carbon::parse($lending->returned)->format('d-m-Y')
                : '-',

            $lending->returned ? 'Returned' : 'Not Returned',

            $lending->edited_by ?? '-',
        ];
    }

    // title di atas
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function($event) {


                $event->sheet->setCellValue('A1', 'Data Lending');

                $event->sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

                $event->sheet->mergeCells('A1:I1');

            },
        ];
    }
}
