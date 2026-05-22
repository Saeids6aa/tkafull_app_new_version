<?php

namespace App\Imports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ExtraMembersSheetReader implements ToCollection, WithHeadingRow
{
    public array $rows = [];

    public function collection(Collection $collection): void
    {
        foreach ($collection as $index => $row) {

            if ($row->filter()->isEmpty()) {
                continue;
            }

            $r = $row->toArray();

                  $this->rows[] = [
                'family_row_key' => isset($r['rmz_alasr'])
                    ? strtoupper(trim($r['rmz_alasr']))
                    : null,

                'name'       => $r['alasm'] ?? null,
                'id_number'  => $r['rkm_alhoy'] ?? null,
                'birth_date' => $r['tarykh_almylad'] ?? null,
                'reason' => $r['alsbb'] ?? null,

                '_sheet' => 'extra_members',
                '_row'   => $index + 2,
            ];
        }
    }
}
