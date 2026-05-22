<?php

namespace App\Exports;

use App\Exports\Sheets\ChildrenSheet;
use App\Exports\Sheets\ExtraMembersSheet;
use App\Exports\Sheets\SpecialNeedsSheet;
use App\Exports\Sheets\WivesSheet;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/*
|--------------------------------------------------------------------------
| Export الرئيسي
|--------------------------------------------------------------------------
*/

class FamiliesImportTemplateExport implements WithMultipleSheets
{
    protected $camp_id;

    public function __construct($camp_id)
    {
        $this->camp_id = $camp_id;
    }

    public function sheets(): array
    {
        return [
            new FamiliesSheet($this->camp_id),
            new WivesSheet(),
            new ChildrenSheet(),
            new ExtraMembersSheet(),
            new SpecialNeedsSheet(),
            new LookupsSheet(),
            new CampInfoSheet($this->camp_id), // 🔥 ربط المخيم
        ];
    }
}

/*
|--------------------------------------------------------------------------
| Families Sheet
|--------------------------------------------------------------------------
*/
class FamiliesSheet implements FromArray, WithTitle, WithEvents
{
    protected $camp_id;

    public function __construct($camp_id)
    {
        $this->camp_id = $camp_id;
    }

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

                // 🔥 Dropdowns (نهائي بدون مشاكل)
                // الحالة الإنسانية
                $this->dropdown($sheet, 'E2:E2000', 'نازح,متضرر جزئياً,مدمر بالكامل,عائلة شهيد,فاقد المعيل');

                // مستوى الاحتياج
                $this->dropdown($sheet, 'F2:F2000', 'عالي,متوسط,منخفض');

                // نوع السكن
                $this->dropdown($sheet, 'I2:I2000', 'خيمة,شقة,بركس,غرفة زراعية,أخرى');

                // حالة السكن
                $this->dropdown($sheet, 'J2:J2000', 'جيد,متوسط,سيء,غير صالح للسكن');

                // الدخل
                $this->dropdown($sheet, 'L2:L2000', 'نعم,لا');

                // 🎨 تصميم
                $lastColumn = 'N';

                $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'FFD966',
                        ],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);

                foreach (range('A', $lastColumn) as $col) {
                    $sheet->getColumnDimension($col)->setWidth(20);
                }

                $sheet->freezePane('A2');
                $sheet->setRightToLeft(true);
            }
        ];
    }

    private function dropdown(Worksheet $sheet, string $cells, string $range): void
    {
        [$start] = explode(':', $cells);
        [$col]   = preg_split('/\d+/', $start);

        for ($row = 2; $row <= 2000; $row++) {

            $validation = $sheet->getCell($col . $row)->getDataValidation();

            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setAllowBlank(true);
            $validation->setShowDropDown(true);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setErrorTitle('قيمة غير صالحة');
            $validation->setError('الرجاء اختيار قيمة من القائمة فقط');
            $validation->setPromptTitle('اختر من القائمة');
            $validation->setPrompt('اختر قيمة صحيحة');

            // 🔥 أهم سطر
            if (str_contains($range, 'lookups')) {
                $validation->setFormula1($range);
            } else {
                $validation->setFormula1('"' . $range . '"');
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| Lookups Sheet (مترجم)
|--------------------------------------------------------------------------
*/
class LookupsSheet implements FromArray, WithTitle, WithEvents
{
    public function title(): string
    {
        return 'lookups';
    }

    public function array(): array
    {
        $humanitarian = $this->enum('families', 'humanitarian_status');
        $needLevels   = $this->enum('families', 'need_level');
        $housingTypes = $this->enum('families', 'housing_type');
        $housingStats = $this->enum('families', 'housing_status');
        $hasIncome = ['نعم', 'لا'];

        $max = max(
            count($humanitarian),
            count($needLevels),
            count($housingTypes),
            count($housingStats),
            count($hasIncome),
        );

        $rows = [[
            'الحالة الإنسانية',
            'مستوى الاحتياج',
            'نوع السكن',
            'حالة السكن',
            'هل يوجد دخل',
        ]];

        for ($i = 0; $i < $max; $i++) {
            $rows[] = [
                $this->translateHumanitarian($humanitarian[$i] ?? null),
                $this->translateNeed($needLevels[$i] ?? null),
                $this->translateHousingType($housingTypes[$i] ?? null),
                $this->translateHousingStatus($housingStats[$i] ?? null),
                null, // 👈 مهم
            ];
        }
        $rows[1][4] = 'نعم';
        $rows[2][4] = 'لا';

        return $rows;
    }

    private function enum(string $table, string $column): array
    {
        $col = DB::selectOne("SHOW COLUMNS FROM {$table} WHERE Field='{$column}'");
        preg_match_all("/'([^']+)'/", $col->Type, $m);
        return $m[1] ?? [];
    }

    private function translateHumanitarian($val)
    {
        return match ($val) {
            'displaced' => 'نازح',
            'partially_damaged' => 'متضرر جزئياً',
            'fully_damaged' => 'مدمر بالكامل',
            'martyrs_family' => 'عائلة شهيد',
            'lost_breadwinner' => 'فاقد المعيل',
            default => null,
        };
    }

    private function translateNeed($val)
    {
        return match ($val) {
            'high' => 'عالي',
            'medium' => 'متوسط',
            'low' => 'منخفض',
            default => null,
        };
    }

    private function translateHousingType($val)
    {
        return match ($val) {
            'tent' => 'خيمة',
            'apartment' => 'شقة',
            'barracks' => 'بركس',
            'farm_room' => 'غرفة زراعية',
            'other' => 'أخرى',
            default => null,
        };
    }

    private function translateHousingStatus($val)
    {
        return match ($val) {
            'good' => 'جيد',
            'medium' => 'متوسط',
            'poor' => 'سيء',
            'uninhabitable' => 'غير صالح للسكن',
            default => null,
        };
    }

    private function translateIncome($val)
    {
        return $val; // 🔥 صار جاهز عربي
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => fn(AfterSheet $e)
            => $e->sheet->getDelegate()->setSheetState(Worksheet::SHEETSTATE_HIDDEN)
        ];
    }
}

/*
|--------------------------------------------------------------------------
| Camp Hidden Sheet
|--------------------------------------------------------------------------
*/
class CampInfoSheet implements FromArray, WithTitle, WithEvents
{
    protected $camp_id;

    public function __construct($camp_id)
    {
        $this->camp_id = $camp_id;
    }

    public function title(): string
    {
        return 'camp_info';
    }

    public function array(): array
    {
        return [
            ['camp_id'],
            [$this->camp_id],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => fn($event)
            => $event->sheet->getDelegate()->setSheetState(Worksheet::SHEETSTATE_HIDDEN)
        ];
    }
}
