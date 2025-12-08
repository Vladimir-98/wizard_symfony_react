<?php

namespace App\ArgumentResolver;

use ReflectionClass;
use App\Exception\ApiValidationException;
use Symfony\Component\HttpFoundation\Request;
use App\Exception\ApiRequestArgumentException;
use App\Helper\Contracts\ApiRequestArgumentInterface;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;


class ApiRequestArgumentResolver implements ValueResolverInterface
{
    private ValidatorInterface $validator;

    private SerializerInterface $serializer;

    public function __construct(
        ValidatorInterface $validator,
        SerializerInterface $serializer
    )
    {
        $this->validator = $validator;
        $this->serializer = $serializer;
    }

    /**
     * @param Request $request
     * @param ArgumentMetadata $argument
     * @return iterable
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        try {

            $type = $argument->getType();

            if (!$type || !class_exists($type)) {
                return [];
            }

            $reflection = new \ReflectionClass($type);

            if (!$reflection->implementsInterface(ApiRequestArgumentInterface::class)) {
                return [];
            }

            $content = $request->getContent();

            $model = $this->serializer->deserialize(
                $content,
                $argument->getType(),
                JsonEncoder::FORMAT
            );

        } catch (\Throwable $throwable) {

            $message = sprintf(
                "Failed to deserialize JSON for '%s': %s",
                $argument->getName(),
                $throwable->getMessage()
            );

            throw new ApiRequestArgumentException($message);
        }

        $errors = $this->validator->validate($model);

        if (count($errors) > 0) {
            throw new ApiValidationException($errors);
        }

        return [$model];
    }
}
