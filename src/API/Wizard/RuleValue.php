<?php

namespace App\API\Wizard;

final class RuleValue
{
    private ?string $value;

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
        return $this->value === '' || $this->value === null;
    }
}