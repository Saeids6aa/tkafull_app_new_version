<?php

namespace App\Imports\Context;

class FamiliesImportContext
{
    public int $camp_id;

    public array $families = [];
    public array $wives = [];
    public array $children = [];
    public array $extraMembers = [];
    public array $specialNeeds = [];

    public array $errors = [];

    protected array $usedFamilyRowKeys = [];
    protected array $usedIdNumbers = [];
    protected array $usedPhones = [];

    public array $acceptedFamilyRowKeys = [];
    public int $totalFamilies = 0;

    public array $summary = [
        'families'      => 0,
        'wives'         => 0,
        'children'      => 0,
        'extra_members' => 0,
        'special_needs' => 0,
    ];

    private static array $headerMap = [
        'rmz_alasr' => 'row_key',
        'asm_alasr' => 'name',
        'rkm_algwal' => 'phone',
        'rkm_alhoy' => 'id_number',
        'alhal_alansany' => 'humanitarian_status',
        'mstoa_alhtyaj' => 'need_level',
        'al3nwan_alsabq' => 'previous_address',
        'al3nwan_alhaly' => 'current_address',
        'no3_alskn' => 'housing_type',
        'hal_alskn' => 'housing_status',
        '3dd_mrat_alnzo7' => 'displacement_count',
        'hl_yogd_dkhl' => 'has_income',
        'mkdar_aldkhl' => 'income_amount',
        'mlahthat' => 'notes',
    ];

    private static array $needMap = [
        'عالي' => 'high',
        'متوسط' => 'medium',
        'منخفض' => 'low',
    ];

    private static array $humanitarianMap = [
        'نازح' => 'displaced',
        'متضرر جزئياً' => 'partially_damaged',
        'مدمر بالكامل' => 'fully_damaged',
        'عائلة شهيد' => 'martyrs_family',
        'فاقد المعيل' => 'lost_breadwinner',
    ];

    private static array $incomeMap = [
        'نعم' => 1,
        'لا' => 0,
    ];

    private static array $genderMap = [
        'ذكر' => 'male',
        'أنثى' => 'female',
    ];

    private static array $specialNeedsMap = [
        'إعاقة' => 'disability',
        'مرض مزمن' => 'chronic_disease',
        'كبير سن' => 'elderly',
        'طفل رضيع' => 'infant',
    ];
    private static array $housingStatusMap = [
        'جيد' => 'good',
        'متوسط' => 'medium',
        'سيء' => 'poor',
        'غير صالح للسكن' => 'uninhabitable',
    ];

    private static array $housingTypeMap = [
        'خيمة' => 'tent',
        'شقة' => 'apartment',
        'بركس' => 'barracks',
        'غرفة زراعية' => 'farm_room',
        'أخرى' => 'other',
    ];

    public function __construct($camp_id)
    {
        $this->camp_id = $camp_id;
    }

    public function build(
        array $families,
        array $wives,
        array $children,
        array $extraMembers,
        array $specialNeeds
    ): void {

        $needMap   = self::$needMap;
        $humanMap  = self::$humanitarianMap;
        $incomeMap = self::$incomeMap;

        foreach ($families as $row) {

            $this->totalFamilies++;

            $rowKey   = $row['row_key'] ?? null;
            $idNumber = $row['id_number'] ?? null;
            $phone    = $row['phone'] ?? null;

            $row['camp_id'] = $this->camp_id;

            // 🔥 mapping + trim
            $need   = trim($row['need_level'] ?? '');
            $human  = trim($row['humanitarian_status'] ?? '');
            $income = trim($row['has_income'] ?? '');
            $status = trim($row['housing_status'] ?? '');
            $type   = trim($row['housing_type'] ?? '');

            $row['housing_status'] = self::$housingStatusMap[$status] ?? 'good';
            $row['housing_type']   = self::$housingTypeMap[$type] ?? 'other';
            $row['need_level']           = $needMap[$need] ?? null;
            $row['humanitarian_status']  = $humanMap[$human] ?? null;
            $row['has_income']           = $incomeMap[$income] ?? 0;

            // 🔥 row_key validation
            if (!$rowKey || !preg_match('/^FAM\d{4}$/', $rowKey)) {
                $this->addError('families', $rowKey, $idNumber, 'row_key غير صالح', $row['_row'] ?? null);
                continue;
            }

            if (isset($this->usedFamilyRowKeys[$rowKey])) {
                $this->addError('families', $rowKey, $idNumber, 'تكرار row_key', $row['_row'] ?? null);
                continue;
            }

            // 🔥 تنظيف رقم الهوية
            $idNumber = preg_replace('/\D/', '', $idNumber);

            if (strlen($idNumber) !== 9) {
                $this->addError(
                    'families',
                    $rowKey,
                    $idNumber,
                    'رقم هوية غير صالح (' . $idNumber . ')',
                    $row['_row'] ?? null
                );
                continue;
            }

            if (isset($this->usedIdNumbers[$idNumber])) {
                $this->addError(
                    'families',
                    $rowKey,
                    $idNumber,
                    'تكرار رقم الهوية (' . $idNumber . ')',
                    $row['_row'] ?? null
                );
                continue;
            }

            // 🔥 تنظيف رقم الجوال
            $phone = preg_replace('/[^0-9]/u', '', $phone);

            if (str_starts_with($phone, '0')) {
                $phone = substr($phone, 1);
            }

            if (strlen($phone) !== 9) {
                $this->addError(
                    'families',
                    $rowKey,
                    $idNumber,
                    'رقم جوال غير صالح (' . $phone . ')',
                    $row['_row'] ?? null
                );
                continue;
            }

            if (isset($this->usedPhones[$phone])) {
                $this->addError(
                    'families',
                    $rowKey,
                    $idNumber,
                    'تكرار رقم الجوال (' . $phone . ')',
                    $row['_row'] ?? null
                );
                continue;
            }

            // 🔥 حفظ القيم بعد التنظيف
            $row['phone']     = $phone;
            $row['id_number'] = $idNumber;

            // 🔥 تسجيل القيم
            $this->usedFamilyRowKeys[$rowKey] = true;
            $this->usedIdNumbers[$idNumber]   = true;
            $this->usedPhones[$phone]         = true;

            // 🔥🔥🔥 الجديد (Ultra Performance)
            // نحسب أفراد العائلة مباشرة بدون loops لاحقة
            $row['family_member'] = 1; // الأب

            $this->families[$rowKey] = $row;
            $this->acceptedFamilyRowKeys[] = $rowKey;
            $this->summary['families']++;
        }

        // 🔥 wives
        foreach ($wives as $row) {
            $rowKey = $row['family_row_key'] ?? null;
            if (!$rowKey || !isset($this->families[$rowKey])) continue;

            $this->wives[$rowKey][] = $row;

            // 🔥 زيادة العدد مباشرة (Ultra fast)
            $this->families[$rowKey]['family_member']++;

            $this->summary['wives']++;
        }

        foreach ($children as $row) {

            $rowKey = isset($row['family_row_key'])
                ? strtoupper(trim($row['family_row_key']))
                : null;

            $gender = isset($row['gender'])
                ? trim($row['gender'])
                : null;

            if (!$rowKey || !isset($this->families[$rowKey])) {
                continue;
            }

            $gender = self::$genderMap[$gender] ?? null;

            if (!$gender) {
                continue;
            }

            $row['gender'] = $gender;
            $this->children[$rowKey][] = $row;

            // 🔥 زيادة العدد
            $this->families[$rowKey]['family_member']++;

            $this->summary['children']++;
        }

        // 🔥 extra members
        foreach ($extraMembers as $row) {
            $rowKey = $row['family_row_key'] ?? null;
            if (!$rowKey || !isset($this->families[$rowKey])) continue;

            $this->extraMembers[$rowKey][] = $row;

            // 🔥 زيادة العدد
            $this->families[$rowKey]['family_member']++;

            $this->summary['extra_members']++;
        }

        // 🔥 special needs (ما بنحسبهم أفراد)
        foreach ($specialNeeds as $row) {
            $rowKey = $row['family_row_key'] ?? null;
            $type   = $row['type'] ?? null;

            if (!$rowKey || !isset($this->families[$rowKey])) continue;

            $type = self::$specialNeedsMap[$type] ?? null;
            if (!$type) continue;

            $row['type'] = $type;

            $this->specialNeeds[$rowKey][] = $row;
            $this->summary['special_needs']++;
        }
    }
    public function addError($sheet, $rowKey, $idNumber, $message, $rowNumber = null)
    {
        $this->errors[] = [
            'sheet'   => $sheet,
            'row_key' => $rowKey ?? '-',
            'row'     => $rowNumber, // 🔥 الجديد
            'id'      => $idNumber,
            'message' => $message,
        ];
    }
}
