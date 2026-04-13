<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class AdminsExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithCustomStartCell,
    WithEvents
{
    public function collection()
    {
        return User::where('role', 'admin')->get();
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
            'Email',
            'Role',
            'Created At',
        ];
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->role,
            $user->created_at->format('d-m-Y'),
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function($event) {

                // Judul
                $event->sheet->setCellValue('A1', 'Data Admin');

                // Style
                $event->sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

                // Merge biar panjang
                $event->sheet->mergeCells('A1:E1');

                // Tambahan info export
                $event->sheet->setCellValue('A2', 'Exported at: ' . now()->format('d-m-Y H:i'));
            },
        ];
    }
}
