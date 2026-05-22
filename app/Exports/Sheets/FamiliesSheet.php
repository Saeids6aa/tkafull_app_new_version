<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;


class FamiliesSheet implements FromArray, WithTitle, WithEvents
{
    public function title(): string
    {
        return 'العائلات';
    }

    public function array(): array
    {
        return [[
            'رمز الأسرة',
            'اسم الأسرة',
            'رقم الجوال',
            'رقم الهوية',
            'الحالة الإنسانية',
            'مستوى الاحتياج',
            'العنوان السابق',
            'العنوان الحالي',
            'نوع السكن',
            'حالة السكن',
            'عدد مرات النزوح',
            'هل يوجد دخل',
            'مقدار الدخل',
            'ملاحظات',
        ]];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // 🔑 توليد row_key
                for ($i = 2; $i <= 11; $i++) {
                    $sheet->setCellValue(
                        "A{$i}",
                        'FAM' . str_pad($i - 1, 4, '0', STR_PAD_LEFT)
                    );
                }

                // 🔥 Dropdowns (بدون bug)
                $this->dropdown($sheet, 'E2:E2000', '=lookups!$A$2:$A$50');
                $this->dropdown($sheet, 'F2:F2000', '=lookups!$B$2:$B$50');
                $this->dropdown($sheet, 'I2:I2000', '=lookups!$C$2:$C$50');
                $this->dropdown($sheet, 'J2:J2000', '=lookups!$D$2:$D$50');
                $this->dropdown($sheet, 'L2:L2000', '=lookups!$E$2:$E$3');

                // 🎨 تصميم الهيدر
                $lastColumn = 'N';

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
                    $sheet->getColumnDimension($col)->setWidth(20);
                }

                // ❄️ تثبيت الهيدر
                $sheet->freezePane('A2');
            }
        ];
    }

    protected function dropdown(Worksheet $sheet, string $cells, string $range): void
    {
        [$start] = explode(':', $cells);
        [$col]   = preg_split('/\d+/', $start);

        for ($row = 2; $row <= 1000; $row++) {

            $validation = $sheet->getCell($col . $row)->getDataValidation();

            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setAllowBlank(true);
            $validation->setShowDropDown(true);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setErrorTitle('قيمة غير صالحة');
            $validation->setError('الرجاء اختيار قيمة من القائمة فقط');
            $validation->setPromptTitle('اختر من القائمة');
            $validation->setPrompt('اختر قيمة صحيحة');
            $validation->setFormula1('"' . $range . '"');
        }
    }
}
