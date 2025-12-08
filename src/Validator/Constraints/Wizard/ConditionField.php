<?php

namespace App\Validator\Constraints\Wizard;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
#[\Attribute] class ConditionField extends Constraint
{
    public string $message = 'This value should not be blank';
}
