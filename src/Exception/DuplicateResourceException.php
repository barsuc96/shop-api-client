<?php

declare(strict_types=1);

namespace ShopApiClient\Exception;

class DuplicateResourceException extends ApiException
{
    public function __construct(string $message = 'Resource already exists')
    {
        parent::__construct($message, 409);
    }
}
