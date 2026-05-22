<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ChildrenSheet implements FromArray, WithTitle, WithEvents
{
    public function title(): string
    {
        return 'الأطفال';
    }

    public function array(): array
    {
        return [[
            'رمز الأسرة',
            'اسم الطفل',
            'رقم الهوية',
            'تاريخ الميلاد',
            'الجنس',
        ]];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $lastColumn = 'E';

                // 🎨 تصميم الهيدر
                $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'FFD966',
                        ],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                ]);

                // 📏 عرض الأعمدة
                foreach (range('A', $lastColumn) as $col) {
                    $sheet->getColumnDimension($col)->setWidth(25);
                }

                // ❄️ تثبيت الهيدر
                $sheet->freezePane('A2');

                // 🔁 RTL
                $sheet->setRightToLeft(true);

                // 🔥 Dropdown للجنس (بدون lookup)
                for ($row = 2; $row <= 2000; $row++) {

                    $validation = $sheet->getCell("E{$row}")->getDataValidation();

                    $validation->setType(DataValidation::TYPE_LIST);
                    $validation->setAllowBlank(true);
                    $validation->setShowDropDown(true);
                    $validation->setFormula1('"ذكر,أنثى"');
                }
            }
        ];
    }
}
