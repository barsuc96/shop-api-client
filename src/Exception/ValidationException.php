<?php

declare(strict_types=1);

namespace ShopApiClient\Exception;

class ValidationException extends ApiException
{
    public function __construct(string $message = 'Validation failed', ?array $errors = null)
    {
        parent::__construct($message, 400, $errors);
    }

    public function getValidationErrors(): ?array
    {
        return $this->getResponseBody();
    }
}
