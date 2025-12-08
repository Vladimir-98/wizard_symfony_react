<?php


namespace App\API\Wizard;

use App\API\BaseResponse;

class ConditionsResponse extends BaseResponse
{
    /**
     * @var Condition[]
     */
    private array $conditions;

    public function __construct($conditions, bool $status = true, string $message = '')
    {
        parent::__construct();
        $this->conditions = $conditions;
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
