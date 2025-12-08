<?php

namespace App\API\Wizard;

use App\Helper\DoctrineBuilder\Builder;

final class RuleType
{
    private ?string $value;

    private const ALLOWED = [
        Builder::COND,
        Builder::DISTINCT,
        Builder::GROUP_BY,
        Builder::GROUP_COND,
        Builder::CHART_NAME,
        Builder::CHART_SELECT,
    ];

    private const TYPES_WITH_FIELD = [
        Builder::COND,
        Builder::GROUP_BY,
        Builder::CHART_NAME,
        Builder::CHART_SELECT,
    ];

    private const TYPES_WITH_OPERATOR = [
        Builder::COND,
        Builder::CHART_SELECT,
    ];

    private function __construct(?string $value)
    {
        $this->value = $value;
    }

    public static function from(?string $value): self
    {
        return new self($value);
    }

    public function isEmpty(): bool
    {
        return empty($this->value);
    }

    public function isAllowed(): bool
    {
        return in_array($this->value, self::ALLOWED, true);
    }

    public function fieldRequired(): bool
    {
        return in_array($this->value, self::TYPES_WITH_FIELD, true);
    }

    public function operatorRequired(): bool
    {
        return in_array($this->value, self::TYPES_WITH_OPERATOR, true);
    }

    public function valueRequired(): bool
    {
        return $this->operatorRequired();
    }

    public function isChartSelect(): bool
    {
        return $this->value === Builder::CHART_SELECT;
    }

    public function isCondition(): bool
    {
        return $this->value === Builder::COND;
    }

    public function isGroupCondition(): bool
    {
        return $this->value === Builder::GROUP_COND;
    }
}
