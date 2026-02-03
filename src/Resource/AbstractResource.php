<?php

declare(strict_types=1);

namespace ShopApiClient\Resource;

use ShopApiClient\Http\HttpClientInterface;
use ShopApiClient\Exception\ApiException;
use ShopApiClient\Exception\AuthenticationException;
use ShopApiClient\Exception\ValidationException;
use ShopApiClient\Exception\DuplicateResourceException;
use ShopApiClient\Exception\HttpException;

abstract class AbstractResource
{
    protected HttpClientInterface $httpClient;
    protected string $baseUrl;
    protected string $username;
    protected string $password;
    protected ?string $host;

    public function __construct(
        HttpClientInterface $httpClient,
        string $baseUrl,
        string $username,
        string $password,
        ?string $host = null
    ) {
        $this->httpClient = $httpClient;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->username = $username;
        $this->password = $password;
        $this->host = $host ?? parse_url($baseUrl, PHP_URL_HOST);
    }

    abstract protected function getEndpoint(): string;

    protected function buildUrl(string $path = ''): string
    {
        return $this->baseUrl . $this->getEndpoint() . $path;
    }

    protected function getHeaders(): array
    {
        $credentials = base64_encode($this->username . ':' . $this->password);

        return [
            'Host' => $this->host,
            'Authorization' => 'Basic ' . $credentials,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    protected function handleResponse(array $response): array
    {
        $statusCode = $response['statusCode'];
        $body = json_decode($response['body'], true) ?? [];

        if ($statusCode >= 200 && $statusCode < 300) {
            return $body;
        }

        switch ($statusCode) {
            case 401:
                throw new AuthenticationException();
            case 400:
                throw new ValidationException('Validation failed', $body);
            case 409:
                throw new DuplicateResourceException($response['body']);
            default:
                throw new HttpException('HTTP error', $statusCode, $body);
        }
    }
}
