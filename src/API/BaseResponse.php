<?php


namespace App\API;

use App\Helper\Contracts\ApiRequestArgumentInterface;

class BaseResponse implements ApiRequestArgumentInterface
{
    /**
     * @var bool
     */
    private bool $status;

    /**
     * @var string
     */
    private string $message;

    public function __construct(bool $status = true, string $message = '')
    {
        $this->status = $status;
        $this->message = $message;
    }

    /**
     * @return bool
     */
    public function isStatus(): bool
    {
        return $this->status;
    }

    /**
     * @param bool $status
     * @return $this
     */
    public function setStatus(bool $status): self
    {
        $this->status = $status;
        return $this;
    }

    /**
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @param string $message
     * @return $this
     */
    public function setMessage(string $message): self
    {
        $this->message = $message;
        return $this;
    }
}
