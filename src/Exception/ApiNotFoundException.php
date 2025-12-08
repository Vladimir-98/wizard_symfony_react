<?php

namespace App\Exception;

use Symfony\Component\HttpFoundation\Response;
use App\Helper\Contracts\ApiExceptionInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class ApiNotFoundException extends \RuntimeException implements ApiExceptionInterface
{
    public function __construct(string $message = '')
    {
        parent::__construct($message, Response::HTTP_NOT_FOUND);
    }

    public function getViolations(): ?ConstraintViolationListInterface
    {
        return null;
    }
}
