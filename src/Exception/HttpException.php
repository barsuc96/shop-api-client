<?php

declare(strict_types=1);

namespace ShopApiClient\Exception;

class HttpException extends ApiException
{
    public function __construct(string $message, int $statusCode, ?array $responseBody = null)
    {
        parent::__construct($message, $statusCode, $responseBody);
    }
}
