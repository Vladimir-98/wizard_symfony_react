<?php

namespace App\Validator\Constraints\Wizard;

use App\API\Wizard\ConditionRules;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class ConditionFieldValidator extends ConstraintValidator
{
    /**
     * @param $value
     * @param Constraint $constraint
     */
    public function validate($value, Constraint $constraint)
    {
        if (!$constraint instanceof ConditionField) {
            throw new UnexpectedTypeException($constraint, ConditionField::class);
        }

        /** @var ConditionRules $rules */
        $rules = $this->context->getObject()->getRules();

        $type = $rules->getType();
        $field = $rules->getField();

        if (!$type->fieldRequired()) return;

        if (!$field->isEmpty()) return;

        $this->context->buildViolation($constraint->message)->addViolation();

    }
}
