<?php

namespace App\API\Wizard;

use App\Validator\Constraints\Wizard\ConditionType;
use App\Validator\Constraints\Wizard\ConditionValue;
use App\Validator\Constraints\Wizard\ConditionField;
use App\Validator\Constraints\Wizard\ConditionLogic;
use App\Validator\Constraints\Wizard\ConditionOperator;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Validator\Constraints as Assert;
use App\Validator\Constraints\Wizard\Condition as WizardCondition;

#[WizardCondition]
class Condition
{
    private ?string $id = null;

    #[ConditionType]
    private ?string $type = null;

    #[ConditionLogic]
    private ?string $logic = null;

    #[ConditionField]
    private ?string $field = null;

    #[ConditionOperator]
    private ?string $operator = null;

    #[ConditionValue]
    private $value;

    #[Ignore]
    private ?ConditionRules $rules = null;

    #[Assert\Valid]
    private array $conditions = [];

    public function __construct()
    {
        $this->rules = new ConditionRules($this);
    }

    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param string|null $id
     * @return $this
     */
    public function setId(?string $id): self
    {
        $this->id = $id;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string|null $type
     * @return $this
     */
    public function setType(?string $type): self
    {
        $this->type = $type;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getLogic(): ?string
    {
        return $this->logic;
    }

    /**
     * @param string|null $logic
     * @return $this
     */
    public function setLogic(?string $logic): self
    {
        $this->logic = $logic;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getField(): ?string
    {
        return $this->field;
    }

    /**
     * @param string|null $field
     * @return $this
     */
    public function setField(?string $field): self
    {
        $this->field = $field;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getOperator(): ?string
    {
        return $this->operator;
    }

    /**
     * @param string|null $operator
     * @return $this
     */
    public function setOperator(?string $operator): self
    {
        $this->operator = $operator;
        return $this;
    }

    /**
     * @return mixed
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * @param mixed $value
     * @return $this
     */
    public function setValue($value): self
    {
        $this->value = $value;
        return $this;
    }

    /**
     * @return array
     */
    public function getConditions(): array
    {
        return $this->conditions;
    }

    /**
     * @param array $conditions
     * @return $this
     */
    public function setConditions(array $conditions): self
    {
        $this->conditions = $conditions;
        return $this;
    }

    /**
     * @param Condition $condition
     * @return $this
     */
    public function addCondition(Condition $condition): self
    {
        $this->conditions[] = $condition;
        return $this;
    }

    /**
     * @return ConditionRules|null
     */
    public function getRules(): ?ConditionRules
    {
        return $this->rules;
    }
}
