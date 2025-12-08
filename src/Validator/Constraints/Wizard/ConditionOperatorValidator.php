<?php

namespace App\Validator\Constraints\Wizard;

use App\API\Wizard\ConditionRules;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class ConditionOperatorValidator extends ConstraintValidator
{
    /**
     * @param $value
     * @param Constraint $constraint
     */
    public function validate($value, Constraint $constraint)
    {
        if (!$constraint instanceof ConditionOperator) {
            throw new UnexpectedTypeException($constraint, ConditionOperator::class);
        }

        /** @var ConditionRules $rules */
        $rules = $this->context->getObject()->getRules();

        $type = $rules->getType();
        $operator = $rules->getOperator();

        if (!$type->operatorRequired()) return;

        if ($operator->isEmpty()) {
            $this->context->buildViolation($constraint->message)->addViolation();
            return;
        }

        if ($type->isChartSelect() && !$operator->allowedForChartSelect()) {
            $this->context->buildViolation($constraint->operatorNotAllowed)->addViolation();
        }

        if ($type->isCondition() && !$operator->allowedForCondition()) {
            $this->context->buildViolation($constraint->operatorNotAllowed)->addViolation();
        }
    }
}
