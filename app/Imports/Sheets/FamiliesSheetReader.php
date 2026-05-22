<?php

namespace App\Imports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class FamiliesSheetReader implements ToCollection, WithHeadingRow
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
            $r = $row->all();
            $this->rows[] = [
                'row_key'             => $r['rmz_alasr'] ?? null,
                'name'                => $r['asm_alasr'] ?? null,
                'phone'               => $r['rkm_algoal'] ?? null,
                'id_number'           => $r['rkm_alhoy'] ?? null,
                'humanitarian_status' => $r['alhal_alansany'] ?? null,
                'need_level'          => $r['msto_alahtyag'] ?? null,
                'previous_address'         => $r['alaanoan_alsabk'] ?? null,
                'current_address'     => $r['alaanoan_alhaly'] ?? null,
                'housing_type'        => $r['noaa_alskn'] ?? null,
                'housing_status'      => $r['hal_alskn'] ?? null,
                'displacement_count'  => $r['aadd_mrat_alnzoh'] ?? null,
                'has_income'          => $r['hl_yogd_dkhl'] ?? null,
                'income_amount'       => $r['mkdar_aldkhl'] ?? null,
                'notes'               => $r['mlahthat'] ?? null,

                // metadata
                '_sheet' => 'families',
                '_row'   => $index + 2,
            ];
        }
    }
}
