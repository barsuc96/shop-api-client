<?php

declare(strict_types=1);

namespace ShopApiClient;

use ShopApiClient\Http\HttpClientInterface;
use ShopApiClient\Http\CurlHttpClient;
use ShopApiClient\Resource\ProducerResource;

class Client
{
    private HttpClientInterface $httpClient;
    private string $baseUrl;
    private string $username;
    private string $password;
    private ?string $host;

    private ?ProducerResource $producerResource = null;

    public function __construct(
        string $baseUrl,
        string $username,
        string $password,
        ?HttpClientInterface $httpClient = null,
        ?string $host = null
    ) {
        $this->baseUrl = $baseUrl;
        $this->username = $username;
        $this->password = $password;
        $this->httpClient = $httpClient ?? new CurlHttpClient();
        $this->host = $host;
    }

    public function producers(): ProducerResource
    {
        if ($this->producerResource === null) {
            $this->producerResource = new ProducerResource(
                $this->httpClient,
                $this->baseUrl,
                $this->username,
                $this->password,
                $this->host
            );
        }

        return $this->producerResource;
    }
}
