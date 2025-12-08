<?php

namespace App\Exception;

use App\Helper\Contracts\ApiExceptionInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class ApiValidationException extends \RuntimeException implements ApiExceptionInterface
{
    /**
     * @var ConstraintViolationListInterface|null
     */
    private ?ConstraintViolationListInterface $violations;

    public function __construct(?ConstraintViolationListInterface $violations = null, string $message = '')
    {
        $this->violations = $violations;
        $message = empty($message) ? 'validation failed' : $message;

        parent::__construct($message, Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function getViolations(): ConstraintViolationListInterface
    {
        return $this->violations;
    }
}
