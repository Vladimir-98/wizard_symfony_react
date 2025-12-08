<?php


namespace App\API\Wizard;


class WizardSettings
{
    private array $types = [];

    private array $fields = [];

    private array $operators = [];

    private array $values = [];

    private array $logics = [];

    /**
     * @return SettingsType[]
     */
    public function getTypes(): array
    {
        return $this->types;
    }

    /**
     * @param SettingsType[] $types
     * @return $this
     */
    public function setTypes(array $types): self
    {
        $this->types = $types;
        return $this;
    }

    /**
     * @return SettingsField[]
     */
    public function getFields(): array
    {
        return $this->fields;
    }

    /**
     * @param SettingsField[] $fields
     * @return $this
     */
    public function setFields(array $fields): self
    {
        $this->fields = $fields;
        return $this;
    }

    /**
     * @return SettingsOperator[]
     */
    public function getOperators(): array
    {
        return $this->operators;
    }

    /**
     * @param SettingsOperator[] $operators
     * @return $this
     */
    public function setOperators(array $operators): self
    {
        $this->operators = $operators;
        return $this;
    }

    /**
     * @return SettingsValue[]
     */
    public function getValues(): array
    {
        return $this->values;
    }

    /**
     * @param SettingsValue[] $values
     * @return $this
     */
    public function setValues(array $values): self
    {
        $this->values = $values;
        return $this;
    }

    /**
     * @return SettingsLogic[]
     */
    public function getLogics(): array
    {
        return $this->logics;
    }

    /**
     * @param SettingsLogic[] $logics
     * @return $this
     */
    public function setLogics(array $logics): self
    {
        $this->logics = $logics;
        return $this;
    }
}
