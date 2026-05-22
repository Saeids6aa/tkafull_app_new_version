<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;

class CampaignTargetEngine
{
    /*
    |--------------------------------------------------------------------------
    | Build Query From Stored Campaign Rules
    |--------------------------------------------------------------------------
    */

    public function buildQuery(int $campaignId): Builder
    {
        $query = DB::table('families as f')
            ->where('f.status', 'approved');

        $rules = DB::table('campaign_targets')
            ->where('campaign_id', $campaignId)
            ->get();

        foreach ($rules as $rule) {
            $this->applyRule(
                $query,
                $rule->field,
                strtoupper($rule->operator),
                $rule->value,
                $rule->value_to
            );
        }

        // =========================
        // 🔥 نفس الترتيب
        // =========================

        $query->orderByRaw("
        FIELD(f.need_level, 'high', 'medium', 'low')
    ");

        $query->orderByRaw("
        CASE
            WHEN f.last_received_at IS NULL THEN 0
            ELSE 1
        END,
        f.last_received_at ASC
    ");

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Build Query From Request (Preview Mode)
    |--------------------------------------------------------------------------
    */

    public function buildFromRequest(Request $request): Builder
    {
        $query = DB::table('families as f')
            ->where('f.status', 'approved');

        // =========================
        // الفلاتر (كما هي)
        // =========================

        if ($request->filled('camps') && is_array($request->camps) && count($request->camps) > 0) {
            $this->applyRule($query, 'camp_id', 'IN', $request->camps);
        }

        if ($request->filled('need_level')) {
            $this->applyRule($query, 'need_level', '=', $request->need_level);
        }

        if ($request->has('has_income') && $request->has_income !== null && $request->has_income !== '') {
            $this->applyRule($query, 'has_income', '=', (int) $request->has_income);
        }

        if ($request->filled('humanitarian_status')) {
            $this->applyRule($query, 'humanitarian_status', '=', $request->humanitarian_status);
        }

        if ($request->filled('special_need_type')) {
            $this->applyRule($query, 'special_need_type', '=', $request->special_need_type);
        }

        $this->handleAgeBetween($query, $request, 'child_age', 'family_childrens', 'c');
        $this->handleAgeBetween($query, $request, 'wife_age', 'family_wives', 'w');
        $this->handleAgeBetween($query, $request, 'member_age', 'family_extra_members', 'm');

        // =========================
        // 🔥 الترتيب الذكي (NEW)
        // =========================

        $query->orderByRaw("
        FIELD(f.need_level, 'high', 'medium', 'low')
    ");

        $query->orderByRaw("
        CASE
            WHEN f.last_received_at IS NULL THEN 0
            ELSE 1
        END,
        f.last_received_at ASC
    ");

        return $query;
    }


    /*
    |--------------------------------------------------------------------------
    | Apply Rule (Core Engine)
    |--------------------------------------------------------------------------
    */

    protected function applyRule(
        Builder $query,
        string $field,
        string $operator,
        $value,
        $valueTo = null
    ): void {

        /*
        |--------------------------------------------------------------------------
        | Special Need (Relation)
        |--------------------------------------------------------------------------
        */

        if ($field === 'special_need_type') {
            $query->whereExists(function ($sub) use ($value) {
                $sub->select(DB::raw(1))
                    ->from('family_special_needs as sn')
                    ->whereColumn('sn.family_id', 'f.id')
                    ->where('sn.type', $value);
            });
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Age Fields
        |--------------------------------------------------------------------------
        */

        if (in_array($field, ['child_age', 'wife_age', 'member_age'])) {
            return; // handled via handleAgeBetween
        }

        /*
        |--------------------------------------------------------------------------
        | Direct Fields (families table)
        |--------------------------------------------------------------------------
        */

        switch ($operator) {

            case '=':
                $query->where("f.$field", $value);
                break;

            case 'IN':
                $values = is_array($value) ? $value : explode(',', $value);
                $query->whereIn("f.$field", $values);
                break;

            case '>':
            case '>=':
            case '<':
            case '<=':
                $query->where("f.$field", $operator, $value);
                break;

            case 'BETWEEN':
                if ($value !== null && $valueTo !== null) {
                    $query->whereBetween("f.$field", [$value, $valueTo]);
                }
                break;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Age Between Handler (Reusable + Safe)
    |--------------------------------------------------------------------------
    */

    protected function handleAgeBetween(
        Builder $query,
        Request $request,
        string $prefix,
        string $table,
        string $alias
    ): void {

        $from = $request->input($prefix . '_from');
        $to   = $request->input($prefix . '_to');

        if ($from !== null && $from !== '' && $to !== null && $to !== '') {

            $query->whereExists(function ($sub) use ($from, $to, $table, $alias) {

                $sub->select(DB::raw(1))
                    ->from("$table as $alias")
                    ->whereColumn("$alias.family_id", 'f.id')
                    ->whereNotNull("$alias.birth_date")
                    ->whereRaw(
                        "TIMESTAMPDIFF(YEAR, $alias.birth_date, CURDATE()) BETWEEN ? AND ?",
                        [(int)$from, (int)$to]
                    );
            });
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Count Stored Campaign
    |--------------------------------------------------------------------------
    */

    public function count(int $campaignId): int
    {
        return $this->buildQuery($campaignId)->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Count From Request (Preview)
    |--------------------------------------------------------------------------
    */

    public function countFromRequest(Request $request): int
    {
        return $this->buildFromRequest($request)->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Get Families
    |--------------------------------------------------------------------------
    */

    public function getFamilies(int $campaignId)
    {
        return $this->buildQuery($campaignId)->get();
    }
    /*
|--------------------------------------------------------------------------
| Get Families From Request (Preview / Store)
|--------------------------------------------------------------------------
*/

    public function getFamiliesFromRequest(Request $request)
    {
        return $this->buildFromRequest($request)->get();
    }
}
