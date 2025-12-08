<?php

namespace App\Validator\Constraints\Wizard;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class Condition extends Constraint
{
    public string $messageGroupCount = 'A group must contain at least one condition';

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
