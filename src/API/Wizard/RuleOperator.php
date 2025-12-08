<?php

namespace App\API\Wizard;

use App\Helper\DoctrineBuilder\Builder;

final class RuleOperator
{
    private ?string $value;

    private const ALLOWED_FOR_OPERATORS = [
        Builder::IN,
        Builder::NOT_IN,
        Builder::GT,
        Builder::GTE,
        Builder::LT,
        Builder::LTE,
        Builder::EQUALS,
        Builder::NOT_EQUALS,
        Builder::SAME,
        Builder::NOT_SAME,
        Builder::IS_NULL,
        Builder::NOT_NULL,
        Builder::BETWEEN,
        Builder::STARTS,
        Builder::ENDS,
        Builder::CONTAINS,
        Builder::NOT_CONTAINS,
        Builder::_OR,
        Builder::_AND,
        Builder::CURR_QUARTET,
        Builder::PREV_QUARTET,
        Builder::CURR_WEEK,
        Builder::PREV_WEEK,
        Builder::CURR_MONTH,
        Builder::PREV_MONTH,
        Builder::CURR_YEAR,
        Builder::PREV_YEAR,
        Builder::RELATIVE_DAYS
    ];

    private const NO_VALUE_OPERATORS = [
        Builder::IS_NULL,
        Builder::NOT_NULL,
        Builder::CURR_WEEK,
        Builder::PREV_WEEK,
        Builder::CURR_YEAR,
        Builder::PREV_YEAR,
        Builder::CURR_MONTH,
        Builder::PREV_MONTH,
        Builder::CURR_QUARTET,
        Builder::PREV_QUARTET
    ];

    private const ALLOWED_FOR_FUNCTIONS = [
        Builder::MAX,
        Builder::MIN,
        Builder::SUM,
        Builder::COUNT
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

    public function allowedForChartSelect(): bool
    {
        return in_array($this->value, self::ALLOWED_FOR_FUNCTIONS, true);
    }

    public function allowedForCondition(): bool
    {
        return in_array($this->value, self::ALLOWED_FOR_OPERATORS, true);
    }

    public function doesNotRequireValue(): bool
    {
        return in_array($this->value, self::NO_VALUE_OPERATORS, true);
    }
}