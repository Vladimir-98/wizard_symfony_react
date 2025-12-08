<?php

namespace App\API;

class ErrorResponse extends BaseResponse
{
    /**
     * @var mixed
     */
    private $details;

    public function __construct(string $message, $details = null)
    {
        $this->details = $details;
        parent::__construct(false, $message);
    }

    /**
     * @return mixed|null
     */
    public function getDetails()
    {
        return $this->details;
    }
}