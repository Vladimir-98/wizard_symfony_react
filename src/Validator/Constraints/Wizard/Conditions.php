<?php

namespace App\Validator\Constraints\Wizard;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class Conditions extends Constraint
{
    public string $chartNameMessage = 'The field name field must not be empty';

    public string $chartSelectMessage = 'The field select field must not be empty';

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
