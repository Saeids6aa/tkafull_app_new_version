<?php

namespace App\Exports\Sheets;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LookupsSheet implements FromArray, WithTitle, WithEvents
{
    public function title(): string
    {
        return 'lookups';
    }

    public function array(): array
    {
        // 🔥 تنظيف البيانات (بدون null)
        $humanitarian = array_values(array_filter($this->enum('families', 'humanitarian_status')));
        $needLevels   = array_values(array_filter($this->enum('families', 'need_level')));
        $housingTypes = array_values(array_filter($this->enum('families', 'housing_type')));
        $housingStats = array_values(array_filter($this->enum('families', 'housing_status')));
        $genders      = array_values(array_filter($this->enum('family_childrens', 'gender')));

        // $hasIncome = ['نعم', 'لا'];

        // 🔥 أقصى عدد صفوف (نخليه ثابت)
        $max = 50;

        $rows = [];

        // ✅ الهيدر (عربي)
        $rows[] = [
            'الحالة الإنسانية',   // A
            'مستوى الاحتياج',     // B
            'نوع السكن',          // C
            'حالة السكن',         // D
            // 'هل يوجد دخل',        // E
            'الجنس',              // F
        ];

        // ✅ تعبئة البيانات بدون فراغات قاتلة
        for ($i = 0; $i < $max; $i++) {
            $rows[] = [
                $this->translateHumanitarian($humanitarian[$i] ?? null),
                $this->translateNeed($needLevels[$i] ?? null),
                $this->translateHousingType($housingTypes[$i] ?? null),
                $this->translateHousingStatus($housingStats[$i] ?? null),
                // ($i < 2) ? $hasIncome[$i] : null, // 🔥 الحل
                $this->translateGender($genders[$i] ?? null),
            ];
        }

        return $rows;
    }

    private function enum(string $table, string $column): array
    {
        $col = DB::selectOne("SHOW COLUMNS FROM {$table} WHERE Field='{$column}'");

        if (!$col || !str_contains($col->Type, 'enum')) {
            return [];
        }

        preg_match_all("/'([^']+)'/", $col->Type, $matches);

        return $matches[1] ?? [];
    }

    // 🔥 ترجمة الحالة الإنسانية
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

    // 🔥 ترجمة مستوى الاحتياج
    private function translateNeed($val)
    {
        return match ($val) {
            'high' => 'عالي',
            'medium' => 'متوسط',
            'low' => 'منخفض',
            default => null,
        };
    }

    // 🔥 ترجمة نوع السكن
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

    // 🔥 ترجمة حالة السكن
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

    // 🔥 ترجمة الجنس
    private function translateGender($val)
    {
        return match ($val) {
            'male' => 'ذكر',
            'female' => 'أنثى',
            default => null,
        };
    }

    // 🔒 إخفاء الشيت
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function ($event) {
                $event->sheet->getDelegate()
                    ->setSheetState(Worksheet::SHEETSTATE_HIDDEN);
            }
        ];
    }
}
