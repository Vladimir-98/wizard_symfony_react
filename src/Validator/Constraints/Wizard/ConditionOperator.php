<?php

namespace App\Validator\Constraints\Wizard;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class ConditionOperator extends Constraint
{
    public string $message = 'This value should not be blank';
    public string $operatorNotAllowed = 'Operator not allowed';
}
