<?php

namespace App\Validator\Constraints\Wizard;

use App\Helper\DoctrineBuilder\Builder;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class ConditionsValidator extends ConstraintValidator
{
    /**
     * @param $value
     * @param Constraint $constraint
     */
    public function validate($value, Constraint $constraint)
    {
        if (!$constraint instanceof Conditions) {
            throw new UnexpectedTypeException($constraint, Conditions::class);
        }

        $chartName = $chartSelect = null;

        foreach ($this->context->getObject()->getConditions() as $key => $condition) {
            if ($condition->getType() === Builder::CHART_NAME) $chartName = true;
            if ($condition->getType() === Builder::CHART_SELECT) $chartSelect = true;
        }

        if (!$chartName) {
            $this->context
                ->buildViolation($constraint->chartNameMessage)
                ->atPath(Builder::CHART_NAME)
                ->addViolation();
        }

        if (!$chartSelect) {
            $this->context
                ->buildViolation($constraint->chartSelectMessage)
                ->atPath(Builder::CHART_SELECT)
                ->addViolation();
        }
    }
}
