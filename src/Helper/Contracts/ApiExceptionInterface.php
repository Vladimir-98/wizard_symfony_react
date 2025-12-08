<?php

namespace App\Helper\Contracts;

use Symfony\Component\Validator\ConstraintViolationListInterface;

interface ApiExceptionInterface
{
    public function getViolations(): ?ConstraintViolationListInterface;
}