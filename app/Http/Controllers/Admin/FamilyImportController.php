<?php

namespace App\Http\Controllers\Admin;

use App\Exports\FamiliesImportTemplateExport;
use App\Http\Controllers\Controller;
use App\Imports\Context\FamiliesImportContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

use App\Imports\FamiliesFullPreviewImport;

use App\Models\Family;
use App\Models\family_children;
use App\Models\family_extra_members;
use App\Models\family_special_needs;
use App\Models\family_wive;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class FamilyImportController extends Controller
{

    public function index()
    {
        $camps = \App\Models\Camp::all();

        return view('dashboard.families.imports.index', compact('camps'));
    }

    /* =====================================================
     * Upload
     * ===================================================== */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:5120'],
            'camp_id' => ['required', 'exists:camps,id'],
        ]);

        $file = $request->file('file');

        // 🔥 توليد ID للاستيراد
        $importId = uniqid();

        // 🔥 اسم الملف
        $fileName = "families_import_{$importId}." . $file->getClientOriginalExtension();

        // 🔥 تخزين الملف
        $file->storeAs('imports', $fileName);

        // 🔥 تخزين بيانات الاستيراد بالسيشن
        session()->put("import_{$importId}", [
            'camp_id' => $request->camp_id,
            'file'    => $fileName,
        ]);

        return response()->json([
            'status'    => 1,
            'msg'       => 'تم رفع الملف بنجاح وجاهز للمعاينة',
            'import_id' => $importId,
            'redirect'  => route('families.import.preview', $importId),
        ]);
    }

    /* =====================================================
     * Preview
     * ===================================================== */
  public function preview($importId)
{
    $data = session("import_{$importId}");

    if (!$data) {
        abort(404, 'بيانات الاستيراد غير موجودة');
    }

    $fileName = $data['file'] ?? null;
    $camp_id  = $data['camp_id'] ?? null;

    if (!$fileName || !$camp_id) {
        abort(400, 'بيانات الاستيراد غير مكتملة');
    }

    $path = "imports/{$fileName}";

    if (!Storage::exists($path)) {
        abort(404, 'ملف الاستيراد غير موجود');
    }

    $import = new FamiliesFullPreviewImport($camp_id);
    Excel::import($import, storage_path("app/{$path}"));

    $context = $import->context;

    $accepted = count($context->acceptedFamilyRowKeys);

    // =========================
    // 🔥 ترجمة (فقط إضافة)
    // =========================

    $fieldLabels = [
        'phone' => 'رقم الجوال',
        'name' => 'الاسم',
        'id_number' => 'رقم الهوية',
        'housing_type' => 'نوع السكن',
        'housing_status' => 'حالة السكن',
        'current_address' => 'العنوان الحالي',
        'previous_address' => 'العنوان السابق',
        'need_level' => 'مستوى الاحتياج',
        'humanitarian_status' => 'الحالة الإنسانية',

    ];

    $valueTranslations = [
        'need_level' => [
            'low' => 'منخفض',
            'medium' => 'متوسط',
            'high' => 'عالي',
        ],
        'humanitarian_status' => [
            'fully_damaged' => 'مدمر بالكامل',
            'partially_damaged' => 'متضرر جزئياً',
            'displaced' => 'نازح',
            'martyrs_family' => 'عائلة شهيد',
            'lost_breadwinner' => 'فاقد المعيل',
        ],
    ];

    // =========================

    $idNumbers = [];

    foreach ($context->families as $row) {
        if (!empty($row['id_number'])) {
            $idNumbers[] = preg_replace('/\D/', '', $row['id_number']);
        }
    }

    $rowKeys = [];

    foreach ($context->families as $row) {
        if (!empty($row['row_key'])) {
            $rowKeys[] = $row['row_key'];
        }
    }

    $existingFamilies = \App\Models\Family::whereIn('row_key', $rowKeys)
        ->get()
        ->keyBy('row_key');

    $updatedCount = 0;
    $newCount = 0;

    $updatedDetails = [];

    foreach ($context->families as $rowKey => $row) {

        $rk = $row['row_key'] ?? null;

        if (!$rk) continue;

        $old = $existingFamilies[$rk] ?? null;

        if (!$old && !empty($row['phone'])) {
            $old = \App\Models\Family::where('phone', $row['phone'])->first();
        }

        if ($old) {

            $changes = [];

            $fields = [
                'phone',
                'name',
                'id_number',
                'housing_type',
                'housing_status',
                'current_address',
                'previous_address',
                'need_level',
                'humanitarian_status',

            ];

            foreach ($fields as $field) {

                $oldValue = trim((string) ($old->$field ?? ''));
                $newValue = trim((string) ($row[$field] ?? ''));

                if ($oldValue != $newValue) {

                    // 🔥 ترجمة القيم
                    if (isset($valueTranslations[$field])) {
                        $oldValue = $valueTranslations[$field][$oldValue] ?? $oldValue;
                        $newValue = $valueTranslations[$field][$newValue] ?? $newValue;
                    }

                    // 🔥 ترجمة اسم الحقل
                    $label = $fieldLabels[$field] ?? $field;

                    $changes[$label] = [
                        'old' => $oldValue === '' ? '-' : $oldValue,
                        'new' => $newValue === '' ? '-' : $newValue,
                    ];
                }
            }

            if (!empty($changes)) {

                $updatedCount++;

                $updatedDetails[] = [
                    'id_number' => $old->id_number,
                    'name'      => $row['name'],
                    'changes'   => $changes,
                ];
            }

        } else {
            $newCount++;
        }
    }

    $updatedDetails = array_slice($updatedDetails, 0, 20);

    $summary = [
        'total'   => $context->totalFamilies,
        'valid'   => $accepted,
        'invalid' => $context->totalFamilies - $accepted,

        'families'      => $context->summary['families'] ?? [],
        'wives'         => $context->summary['wives'] ?? [],
        'children'      => $context->summary['children'] ?? [],
        'extra_members' => $context->summary['extra_members'] ?? [],

        'updated' => $updatedCount,
        'new'     => $newCount,
    ];

    session()->put("import_preview_updated", $updatedDetails);

    return view('dashboard.families.imports.preview', [
        'summary'        => $summary,
        'errors'         => $context->errors ?? [],
        'importId'       => $importId,
        'updatedDetails' => $updatedDetails,
    ]);
}
    /* =====================================================
     * Execute (المهم)
     * ===================================================== */
    public function execute($importId)
    {
        $data = session("import_{$importId}");

        if (!$data) {
            abort(404, 'بيانات الاستيراد غير موجودة');
        }

        $campId = $data['camp_id'] ?? null;

        if (!$campId) {
            abort(400, 'camp_id غير موجود');
        }

        $path = "imports/" . $data['file'];

        if (!Storage::exists($path)) {
            abort(404, 'ملف الاستيراد غير موجود');
        }

        $import = new FamiliesFullPreviewImport($campId);
        Excel::import($import, storage_path("app/{$path}"));

        $context = $import->context;

        DB::beginTransaction();

        try {

            /** =========================
             * 🔥 1. تجهيز العائلات
             * ========================= */
            $familiesInsert = [];
            $rowKeyMap = [];

            foreach ($context->families as $rowKey => $row) {

                // 🔥 تنظيف رقم الهوية (مهم جداً)
                $idNumber = preg_replace('/\D/', '', $row['id_number'] ?? '');

                if (!$idNumber || strlen($idNumber) !== 9) {
                    continue; // تجاهل السجل الغلط
                }

                $familiesInsert[] = [
                    'row_key'            => $row['row_key'] ?? null, // 🔥 الجديد
                    'name'                 => $row['name'],
                    'phone'                => $row['phone'],
                    'id_number'            => $idNumber,
                    'family_member'        => $row['family_member'] ?? 0,
                    'current_address'      => $row['current_address'] ?? null,
                    'previous_address'     => $row['previous_address'] ?? null, // 🔥🔥 المضاف
                    'housing_type'         => $row['housing_type'] ?? null,
                    'housing_status'       => $row['housing_status'] ?? null,
                    'humanitarian_status'  => $row['humanitarian_status'],
                    'need_level'           => $row['need_level'],
                    'has_income'           => $row['has_income'],
                    'camp_id'              => $campId,
                    'updated_at'           => now(),
                    'created_at'           => now(),
                ];

                $rowKeyMap[$rowKey] = $idNumber;
            }

            /** =========================
             * 🔥 2. upsert (حسب الهوية)
             * ========================= */
            foreach (array_chunk($familiesInsert, 500) as $chunk) {
                Family::upsert(
                    $chunk,
                    ['row_key'], // 🔥 بدل id_number
                    [
                        'name',
                        'phone',
                        'id_number',
                        'family_member',
                        'current_address',
                        'previous_address',
                        'housing_type',
                        'housing_status',
                        'humanitarian_status',
                        'need_level',
                        'has_income',
                        'camp_id',
                        'updated_at'
                    ]
                );
            }

            /** =========================
             * 🔥 3. جلب IDs الحقيقية
             * ========================= */
            $familiesIds = Family::whereIn(
                'id_number',
                collect($familiesInsert)->pluck('id_number')
            )->pluck('id', 'id_number')->toArray();

            foreach ($rowKeyMap as $key => $idNumber) {
                $rowKeyMap[$key] = $familiesIds[$idNumber] ?? null;
            }

            /** =========================
             * 🔥 4. حذف العلاقات القديمة
             * ========================= */
            $familyIds = array_values(array_filter($rowKeyMap));

            DB::table('family_wives')->whereIn('family_id', $familyIds)->delete();
            DB::table('family_childrens')->whereIn('family_id', $familyIds)->delete();
            DB::table('family_extra_members')->whereIn('family_id', $familyIds)->delete();
            DB::table('family_special_needs')->whereIn('family_id', $familyIds)->delete();

            /** =========================
             * 🔥 5. تجهيز العلاقات
             * ========================= */
            $wivesInsert = [];
            $childrenInsert = [];
            $extraInsert = [];
            $needsInsert = [];

            foreach ($context->families as $rowKey => $row) {

                $familyId = $rowKeyMap[$rowKey] ?? null;
                if (!$familyId) continue;

                // 🔥 wives
                foreach ($context->wives[$rowKey] ?? [] as $wife) {

                    $wivesInsert[] = [
                        'family_id'  => $familyId,
                        'name'       => $wife['name'] ?? null,
                        'id_number'  => preg_replace('/\D/', '', $wife['id_number'] ?? '') ?: null,
                        'birth_date' => $this->normalizeDate($wife['birth_date'] ?? null),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                // 🔥 children
                foreach ($context->children[$rowKey] ?? [] as $child) {

                    $childrenInsert[] = [
                        'family_id'  => $familyId,
                        'name'       => $child['name'] ?? null,
                        'id_number'  => preg_replace('/\D/', '', $child['id_number'] ?? '') ?: null,
                        'birth_date' => $this->normalizeDate($child['birth_date'] ?? null),
                        'gender'     => $child['gender'] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                // 🔥 extra
                foreach ($context->extraMembers[$rowKey] ?? [] as $extra) {

                    $extraInsert[] = [
                        'family_id'  => $familyId,
                        'name'       => $extra['name'] ?? null,
                        'id_number'  => preg_replace('/\D/', '', $extra['id_number'] ?? '') ?: null,
                        'birth_date' => $this->normalizeDate($extra['birth_date'] ?? null),
                        'reason'     => $extra['reason'] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                // 🔥 needs
                foreach ($context->specialNeeds[$rowKey] ?? [] as $need) {

                    $needsInsert[] = [
                        'family_id'  => $familyId,
                        'type'       => $need['type'] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            /** =========================
             * 🔥 6. bulk insert
             * ========================= */
            foreach (array_chunk($wivesInsert, 500) as $chunk) {
                DB::table('family_wives')->insert($chunk);
            }

            foreach (array_chunk($childrenInsert, 500) as $chunk) {
                DB::table('family_childrens')->insert($chunk);
            }

            foreach (array_chunk($extraInsert, 500) as $chunk) {
                DB::table('family_extra_members')->insert($chunk);
            }

            foreach (array_chunk($needsInsert, 500) as $chunk) {
                DB::table('family_special_needs')->insert($chunk);
            }

            DB::commit();

            return redirect()->route('families.index')
                ->with('success', 'تم الاستيراد والتحديث بنجاح 🔥');
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    // public function downloadTemplate()
    // {
    //     return Excel::download(
    //         new FamiliesImportTemplateExport(),
    //         'families_import_template.xlsx'
    //     );
    // }



    function normalizeDate($value)
    {
        if (!$value) return null;

        // 🔥 إذا كان رقم (Excel serial)
        if (is_numeric($value)) {
            return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)
                ->format('Y-m-d');
        }

        // 🔥 إذا كان نص (30/05/1995 أو 1995-05-30)
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    public function normalizeIdNumber($value)
    {
        if (!$value) return null;

        $clean = preg_replace('/\D/', '', $value);

        return $clean !== '' ? $clean : null;
    }


    public function updatedRecordsDT(Request $request)
    {
        $data = session("import_preview_updated", []);
        return DataTables::of(collect($data))

            ->addColumn('id_number', function ($row) {
                return $row['id_number'] ?? '-';
            })

            ->addColumn('name', function ($row) {
                return $row['name'] ?? '-';
            })

            ->addColumn('changes', function ($row) {

                $html = '<div class="changes-wrapper">';

                foreach ($row['changes'] as $field => $change) {

                    $html .= '
            <div class="change-item">

                <div class="change-label">
                    ' . $field . '
                </div>

                <div class="change-values">

                    <span class="old">
                        ' . ($change['old'] ?? '-') . '
                    </span>

                    <span class="arrow">→</span>

                    <span class="new">
                        ' . ($change['new'] ?? '-') . '
                    </span>

                </div>

            </div>
        ';
                }

                $html .= '</div>';

                return $html;
            })

            ->rawColumns(['changes'])
            ->make(true);
    }
}
