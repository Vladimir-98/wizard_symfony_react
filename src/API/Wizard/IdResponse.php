<?php


namespace App\API\Wizard;

use App\API\BaseResponse;

class IdResponse extends BaseResponse
{
    /**
     * @var int|null $id
     */
    private ?int $id;

    public function __construct(?int $id)
    {
        $this->id = $id;
        parent::__construct();
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }
}
