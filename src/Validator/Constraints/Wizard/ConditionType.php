<?php

namespace App\Validator\Constraints\Wizard;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class ConditionType extends Constraint
{
    public string $message = 'This value should not be blank';
    public string $prohibitedMessage = 'This is a prohibited type';
}
