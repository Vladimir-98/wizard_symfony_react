<?php

namespace App\API\Wizard;

final class ConditionRules
{
    private Condition $condition;

    public function __construct(Condition $condition)
    {
        $this->condition = $condition;
    }

    /**
     * @return RuleType|string|null
     */
    public function getType(): RuleType|string|null
    {
        return RuleType::from($this->condition->getType());
    }

    /**
     * @return RuleField|string|null
     */
    public function getField(): string|RuleField|null
    {
        return RuleField::from($this->condition->getField());
    }

    /**
     * @return RuleOperator|string|null
     */
    public function getOperator(): RuleOperator|string|null
    {
        return RuleOperator::from($this->condition->getOperator());
    }

    /**
     * @return RuleValue|string|null
     */
    public function getValue(): RuleValue|string|null
    {
        return RuleValue::from($this->condition->getValue());
    }

    /**
     * @return RuleLogic|string|null
     */
    public function getLogic(): RuleLogic|string|null
    {
        return RuleLogic::from($this->condition->getLogic());
    }
}
