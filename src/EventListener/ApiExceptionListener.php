<?php

namespace App\EventListener;

use App\API\ErrorResponse;
use App\Helper\FilePutHelper;
use App\API\ErrorDebugDetails;
use App\API\ErrorValidationDetail;
use Symfony\Component\HttpFoundation\Response;
use App\Helper\Contracts\ApiExceptionInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class ApiExceptionListener
{
    use FilePutHelper;

    /**
     * @var bool
     */
    private bool $isDebug;

    /**
     * @var SerializerInterface
     */
    private SerializerInterface $serializer;

    public function __construct(bool $isDebug, SerializerInterface $serializer)
    {
        $this->isDebug = $isDebug;
        $this->serializer = $serializer;
    }

    public function __invoke(ExceptionEvent $event): void
    {
        $throwable = $event->getThrowable();

        if (!($throwable instanceof ApiExceptionInterface)) {
            return;
        }

        $code = $throwable->getCode() == 0
            ? Response::HTTP_INTERNAL_SERVER_ERROR
            : $throwable->getCode();

        $details = !empty($throwable->getViolations())
            ? $this->formatViolations($throwable->getViolations())
            : [];

        if ($code === Response::HTTP_INTERNAL_SERVER_ERROR) {

            $prev = $throwable->getPrevious();

            if ($prev) {
                self::log('', 'api-exception', [
                    'line' => $prev->getLine(),
                    'file' => $prev->getFile(),
                    'message' => $prev->getMessage(),
                    'trace' => $prev->getTraceAsString()
                ]);

                if ($this->isDebug) {
                    $details = new ErrorDebugDetails($prev->getTraceAsString());
                }
            }

        }

        $message = !empty($throwable->getMessage())
            ? $throwable->getMessage()
            : Response::$statusTexts[$code];

        $errorResponse = new ErrorResponse(
            $message,
            $details
        );

        $data = $this->serializer->serialize($errorResponse, JsonEncoder::FORMAT);

        $event->setResponse(new JsonResponse($data, $code, [], true));
    }

    /**
     * @param ConstraintViolationListInterface $violations
     */
    private function formatViolations(ConstraintViolationListInterface $violations): array
    {
        $details = [];

        /** @var ConstraintViolationInterface $violation */
        foreach ($violations as $violation) {
            $details[] = new ErrorValidationDetail($violation->getPropertyPath(), $violation->getMessage());
        }

        return $details;
    }
}
