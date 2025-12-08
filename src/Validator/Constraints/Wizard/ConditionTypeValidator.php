<?php

namespace App\Validator\Constraints\Wizard;

use App\API\Wizard\ConditionRules;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class ConditionTypeValidator extends ConstraintValidator
{
    /**
     * @param $value
     * @param Constraint $constraint
     */
    public function validate($value, Constraint $constraint)
    {
        if (!$constraint instanceof ConditionType) {
            throw new UnexpectedTypeException($constraint, ConditionType::class);
        }

        /** @var ConditionRules $rules */
        $rules = $this->context->getObject()->getRules();

        $type = $rules->getType();

        if ($type->isEmpty()) {
            $this->context
                ->buildViolation($constraint->message)
                ->addViolation();
        }

        if (!$type->isAllowed()) {
            $this->context
                ->buildViolation($constraint->prohibitedMessage)
                ->addViolation();
        }
    }
}
