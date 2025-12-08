<?php

namespace App\Exception;

use Throwable;
use App\Helper\Contracts\ApiExceptionInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\ConstraintViolationListInterface;

final class ApiServerErrorException extends \RuntimeException implements ApiExceptionInterface
{
    public function __construct(
        ?Throwable $throwable = null,
        string $message = 'Internal Server Error'
    )
    {
        parent::__construct($message, Response::HTTP_INTERNAL_SERVER_ERROR, $throwable);
    }

    public function getViolations(): ?ConstraintViolationListInterface
    {
        return null;
    }

}
