<?php

namespace App\API\Wizard;

use App\Validator\Constraints\Wizard\Conditions;
use App\Helper\Contracts\ApiRequestArgumentInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[Conditions]
class ConditionsRequest implements ApiRequestArgumentInterface
{
    #[Assert\Valid]
    private array $conditions = [];

    #[Assert\NotBlank]
    private ?int $wizard = null;

    /**
     * @return int|null
     */
    public function getWizard(): ?int
    {
        return $this->wizard;
    }

    /**
     * @param int|null $wizard
     * @return $this
     */
    public function setWizard(?int $wizard): self
    {
        $this->wizard = $wizard;
        return $this;
    }

    /**
     * @return Condition[]
     */
    public function getConditions(): array
    {
        return $this->conditions;
    }

    /**
     * @param Condition[] $conditions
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
}
