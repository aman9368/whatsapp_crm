<?php

namespace App\Modules\Meetings\Exceptions;

use Exception;

class ZoomApiException extends Exception
{
    protected int $statusCode;
    protected array $responseData;

    public function __construct(string $message, int $statusCode = 500, array $responseData = [])
    {
        parent::__construct($message, $statusCode);
        $this->statusCode = $statusCode;
        $this->responseData = $responseData;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getResponseData(): array
    {
        return $this->responseData;
    }
}
