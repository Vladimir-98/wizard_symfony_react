<?php

namespace App\Exception;

use Symfony\Component\HttpFoundation\Response;
use App\Helper\Contracts\ApiExceptionInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class ApiRequestArgumentException extends \RuntimeException implements ApiExceptionInterface
{
    public function __construct(string $message)
    {
        parent::__construct($message, Response::HTTP_BAD_REQUEST);
    }

    public function getViolations(): ?ConstraintViolationListInterface
    {
        return null;
    }
}
