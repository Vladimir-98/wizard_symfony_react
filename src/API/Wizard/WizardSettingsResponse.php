<?php

namespace App\API\Wizard;

use App\API\BaseResponse;

class WizardSettingsResponse extends BaseResponse
{
    /**
     * @var WizardSettings
     */
    private WizardSettings $settings;

    /**
     * @var Condition[]
     */
    private array $conditions = [];

    public function __construct(
        WizardSettings $settings,
        array $conditions
    )
    {
        parent::__construct();
        $this->settings = $settings;
        $this->conditions = $conditions;
    }

    /**
     * @return WizardSettings
     */
    public function getSettings(): WizardSettings
    {
        return $this->settings;
    }

    /**
     * @param WizardSettings $settings
     * @return $this
     */
    public function setSettings(WizardSettings $settings): self
    {
        $this->settings = $settings;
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
}
