<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class FamilyFilter
{
    protected Builder $query;
    protected array $filters;

    public function __construct(Builder $query, array $filters)
    {
        $this->query   = $query;
        $this->filters = $filters;
    }

    public function apply(): Builder
    {
        return $this
            ->status()
            ->camp()
            ->idNumber()
            ->familyMember()
            ->housingType()
            ->humanitarianStatus()
            ->hasIncome()
            ->needLevel()
            ->specialNeeds()
            ->applyQuery();
    }

    protected function status(): self
    {
        if (!empty($this->filters['status'])) {
            $this->query->where('families.status', $this->filters['status']);
        }
        return $this;
    }

    protected function camp(): self
    {
        if (!empty($this->filters['camp_id'])) {
            $this->query->where('families.camp_id', $this->filters['camp_id']);
        }
        return $this;
    }

    protected function idNumber(): self
    {
        if (!empty($this->filters['id_number'])) {
            $this->query->where('families.id_number', 'like', '%' . $this->filters['id_number'] . '%');
        }
        return $this;
    }

    protected function familyMember(): self
    {
        if (!empty($this->filters['family_member'])) {
            $this->query->where('families.family_member', $this->filters['family_member']);
        }
        return $this;
    }

    protected function housingType(): self
    {
        if (!empty($this->filters['housing_type'])) {
            $this->query->where('families.housing_type', $this->filters['housing_type']);
        }
        return $this;
    }

    protected function humanitarianStatus(): self
    {
        if (!empty($this->filters['humanitarian_status'])) {
            $this->query->where('families.humanitarian_status', $this->filters['humanitarian_status']);
        }
        return $this;
    }

    protected function hasIncome(): self
    {
        if (isset($this->filters['has_income']) && $this->filters['has_income'] !== '') {
            $this->query->where('families.has_income', $this->filters['has_income']);
        }
        return $this;
    }

    protected function needLevel(): self
    {
        if (!empty($this->filters['need_level'])) {
            $this->query->where('families.need_level', $this->filters['need_level']);
        }
        return $this;
    }

    protected function specialNeeds(): self
    {
        if (!empty($this->filters['special_need_type'])) {
            $this->query->whereHas('specialNeeds', function ($q) {
                $q->where('type', $this->filters['special_need_type']);
            });
        }

        return $this;
    }

    protected function applyQuery(): Builder
    {
        return $this->query;
    }
}
