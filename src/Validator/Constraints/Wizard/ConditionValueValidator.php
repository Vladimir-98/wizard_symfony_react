<?php

namespace App\Validator\Constraints\Wizard;

use App\API\Wizard\ConditionRules;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class ConditionValueValidator extends ConstraintValidator
{
    /**
     * @param $value
     * @param Constraint $constraint
     */
    public function validate($value, Constraint $constraint)
    {
        if (!$constraint instanceof ConditionValue) {
            throw new UnexpectedTypeException($constraint, ConditionValue::class);
        }

        /** @var ConditionRules $rules */
        $rules = $this->context->getObject()->getRules();

        $type = $rules->getType();
        $value = $rules->getValue();
        $operator = $rules->getOperator();

        if (!$type->operatorRequired()) return;

        if ($type->isCondition() && $operator->doesNotRequireValue()) return;

        if ($value->isEmpty()) {
            $this->context
                ->buildViolation($constraint->message)
                ->addViolation();
        }
    }
}
