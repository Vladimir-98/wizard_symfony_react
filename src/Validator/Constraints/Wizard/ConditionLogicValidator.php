<?php

namespace App\Validator\Constraints\Wizard;

use App\API\Wizard\ConditionRules;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class ConditionLogicValidator extends ConstraintValidator
{
    /**
     * @param $value
     * @param Constraint $constraint
     */
    public function validate($value, Constraint $constraint)
    {
        if (!$constraint instanceof ConditionLogic) {
            throw new UnexpectedTypeException($constraint, ConditionLogic::class);
        }

        /** @var ConditionRules $rules */
        $rules = $this->context->getObject()->getRules();

        $type = $rules->getType();
        $logic = $rules->getLogic();

        if (!$type->isGroupCondition()) return;

        if (!$logic->isEmpty()) return;

        $this->context
            ->buildViolation($constraint->message)
            ->addViolation();
    }
}
