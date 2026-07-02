<?php

namespace App\Exports;

use App\Models\DailyTask;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class TasksExport implements FromCollection, WithHeadings, WithMapping, WithDrawings, WithEvents
{
    protected $type;

    public function __construct($type)
    {
        $this->type = $type;
    }

    public function collection()
    {
        $query = DailyTask::where('type', $this->type);

        // Pastikan menggunakan 'whereBetween' (tanpa 's' di depan)
        if (request()->has(['start_date', 'end_date']) && request()->start_date && request()->end_date) {
            $query->whereBetween('created_at', [
                request()->start_date . ' 00:00:00',
                request()->end_date . ' 23:59:59'
            ]);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return ['ID', 'Task', 'Lokasi', 'Status', 'Foto Before', 'Foto After'];
    }

    public function map($task): array
    {
        // Kolom Foto dibiarkan kosong karena akan diisi oleh Drawing
        return [
            $task->id,
            $task->task,
            $task->location,
            $task->status,
            '',
            '',
        ];
    }

    public function drawings()
    {
        $drawings = [];
        $tasks = $this->collection();

        foreach ($tasks as $index => $task) {
            $row = $index + 2; // Data dimulai dari baris ke-2

            // 1. Validasi Foto Before
            if (!empty($task->photo_before)) {
                // Menggunakan storage_path karena ini adalah path server internal yang paling aman
                $pathBefore = storage_path('app/public/' . $task->photo_before);

                if (file_exists($pathBefore)) {
                    $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                    $drawing->setName('Before');
                    $drawing->setDescription('Task Before Photo');
                    $drawing->setPath($pathBefore);
                    $drawing->setHeight(40); // Sedikit lebih kecil dari row height 50 agar ada margin
                    $drawing->setCoordinates('E' . $row);

                    // Menambahkan offset agar foto berada di tengah-tengah sel
                    $drawing->setOffsetX(5);
                    $drawing->setOffsetY(5);

                    $drawings[] = $drawing;
                }
            }

            // 2. Validasi Foto After
            if (!empty($task->photo_after)) {
                $pathAfter = storage_path('app/public/' . $task->photo_after);

                if (file_exists($pathAfter)) {
                    $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                    $drawing->setName('After');
                    $drawing->setDescription('Task After Photo');
                    $drawing->setPath($pathAfter);
                    $drawing->setHeight(40);
                    $drawing->setCoordinates('F' . $row);

                    $drawing->setOffsetX(5);
                    $drawing->setOffsetY(5);

                    $drawings[] = $drawing;
                }
            }
        }

        return $drawings;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Mengatur tinggi semua baris data agar cukup untuk gambar (50px)
                $event->sheet->getDelegate()->getDefaultRowDimension()->setRowHeight(50);

                // Opsional: Mengatur lebar kolom agar lebih proporsional
                $event->sheet->getDelegate()->getColumnDimension('B')->setWidth(30);
                $event->sheet->getDelegate()->getColumnDimension('E')->setWidth(15);
                $event->sheet->getDelegate()->getColumnDimension('F')->setWidth(15);
            },
        ];
    }
}
