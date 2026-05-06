<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class RiwayatExport implements FromView, ShouldAutoSize, WithEvents
{
    protected $riwayat, $start, $end;

    public function __construct($riwayat, $start, $end)
    {
        $this->riwayat = $riwayat;
        $this->start = $start;
        $this->end = $end;
    }

    public function view(): View
    {
        return view('exports.riwayat', [
            'riwayat' => $this->riwayat,
            'start' => $this->start,
            'end' => $this->end,
        ]);
    }

    public function registerEvents(): array
{
    return [
        AfterSheet::class => function($event) {

            $sheet = $event->sheet->getDelegate();

     
            $sheet->mergeCells('A1:I1');
            $sheet->mergeCells('A2:I2');

            $sheet->getStyle('A1')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 14,
                ],
                'alignment' => [
                    'horizontal' => 'center',
                ],
            ]);

            $sheet->getStyle('A2')->applyFromArray([
                'alignment' => [
                    'horizontal' => 'center',
                ],
            ]);

        
            $rowCount = $sheet->getHighestRow();

       
            $sheet->getStyle('A4:I' . $rowCount)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],
            ]);

           
            $sheet->getStyle('A4:I4')->applyFromArray([
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9D9D9']
                ],
            ]);

          
            $sheet->getStyle('D5:I' . $rowCount)
                  ->getAlignment()
                  ->setHorizontal('right');

            
            $sheet->getStyle('D5:I' . $rowCount)
                  ->getNumberFormat()
                  ->setFormatCode('"Rp"#,##0');

        }
    ];

}
}