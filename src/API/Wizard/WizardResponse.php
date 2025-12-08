<?php

namespace App\API\Wizard;

use App\API\BaseResponse;

class WizardResponse extends BaseResponse
{
    /**
     * @var Wizard|null
     */
    private ?Wizard $wizard;

    /**
     * @var Choice[]
     */
    private array $choices = [];

    public function __construct(Wizard $wizard, array $choices)
    {
        parent::__construct();
        $this->wizard = $wizard;
        $this->choices = $choices;
    }

    /**
     * @return Wizard|null
     */
    public function getWizard(): ?Wizard
    {
        return $this->wizard;
    }

    /**
     * @param Wizard|null $wizard
     * @return $this
     */
    public function setWizard(?Wizard $wizard): self
    {
        $this->wizard = $wizard;
        return $this;
    }

    /**
     * @return Choice[]
     */
    public function getChoices(): array
    {
        return $this->choices;
    }

    /**
     * @param Choice[] $choices
     * @return $this
     */
    public function setChoices(array $choices): self
    {
        $this->choices = $choices;
        return $this;
    }
}
