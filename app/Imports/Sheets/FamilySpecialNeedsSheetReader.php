<?php

namespace App\Imports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class FamilySpecialNeedsSheetReader implements ToCollection, WithHeadingRow
{
    public array $rows = [];

public function collection(Collection $collection): void
{
    foreach ($collection as $index => $row) {

        // 🔥 تجاهل الصفوف الفاضية
        if ($row->filter()->isEmpty()) {
            continue;
        }

        // 🔥 تحويل سريع
        $r = $row->toArray();

              $this->rows[] = [
                'family_row_key' => isset($r['rmz_alasr'])
                    ? strtoupper(trim($r['rmz_alasr']))
                    : null,

                'type'       => $r['noaa_alahtyag'] ?? null,


                '_sheet' => 'family_special_needs',
                '_row'   => $index + 2,
            ];
    }
}
}
