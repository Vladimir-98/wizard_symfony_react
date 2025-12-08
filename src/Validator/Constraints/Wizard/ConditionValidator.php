<?php

namespace App\Validator\Constraints\Wizard;

use App\API\Wizard\Condition;
use App\Helper\DoctrineBuilder\Builder;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use App\Validator\Constraints\Wizard\Condition as ConditionConstraint;

class ConditionValidator extends ConstraintValidator
{
    /**
     * @param $value
     * @param Constraint $constraint
     */
    public function validate($value, Constraint $constraint)
    {
        if (!$constraint instanceof ConditionConstraint || !$value instanceof Condition) {
            throw new UnexpectedTypeException($constraint, ConditionConstraint::class);
        }

        $type = $value->getType();

        if ($type !== Builder::GROUP_COND) {
            return;
        }

        $onlyConditions = array_filter($value->getConditions(),
            fn(Condition $c) => $c->getType() === Builder::COND
        );

        if (count($onlyConditions) < 1) {
            $this->context
                ->buildViolation($constraint->messageGroupCount)
                ->addViolation();
        }
    }
}
