<?php

declare(strict_types=1);

namespace ShopApiClient\Exception;

class AuthenticationException extends ApiException
{
    public function __construct(string $message = 'Authentication failed')
    {
        parent::__construct($message, 401);
    }
}
