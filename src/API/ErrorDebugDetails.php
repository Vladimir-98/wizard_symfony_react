<?php

namespace App\API;

class ErrorDebugDetails
{
    /**
     * @var string
     */
    private string $trace;

    public function __construct(string $trace)
    {
        $this->trace = $trace;
    }

    /**
     * @return string
     */
    public function getTrace(): string
    {
        return $this->trace;
    }
}