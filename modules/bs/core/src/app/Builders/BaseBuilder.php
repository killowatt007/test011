<?php

namespace BS\Modules\Core\app\Builders;

use App\Facades\Settings;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class BaseBuilder extends Builder
{
    public function orderByNatural($field, $direction = 'asc'): self
    {
        return $this->orderByRaw("
            CAST(REGEXP_REPLACE($field, '[^0-9]', '') AS UNSIGNED) $direction,
            REGEXP_REPLACE($field, '[0-9]', '') $direction
        ");
    }

    public function orderByNumeric($field, $direction = 'asc'): self
    {
        return $this->orderByRaw("CAST($field AS UNSIGNED) $direction");
    }

    public function whereDateRange($field, $from, $to, $withTime = false): self
    {
        if ($from)                                                                  // @@@
            $this->where($field, '>=', $this->getDate($from, $withTime));

        if ($to)
            $this->where($field, '<=', $this->getDate($to, $withTime));

        return $this;
    }

    public function applyQueryModifier(string $class, array $args = []): self
    {
        new $class($this, ...$args);
        return $this;
    }

    private function getDate($date, $withTime)
    {
        if ($withTime) {
            $date = Carbon::parse($date, Settings::get('time_zone'))->utc()->toDateTimeString();
        }

        return $date;
    }

    private array $caseList = [];

    public function addCase(string $key, string $case): static
    {
        if (!isset($this->caseList[$key])) {
            $this->caseList[$key] = [];
        }

        $this->caseList[$key][] = $case;
        return $this;
    }

    public function buildCases(): static
    {
        foreach ($this->caseList as $key => $group) {
            $this->selectRaw("
                CASE
                    ". implode("\n", $group) ."
                    ELSE NULL
                END AS $key
            ");
        }

        return $this;
    }
}
