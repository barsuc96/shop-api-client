<?php

declare(strict_types=1);

namespace ShopApiClient\Resource;

use ShopApiClient\Model\Producer;

class ProducerResource extends AbstractResource
{
    protected function getEndpoint(): string
    {
        return '/shop_api/v1/producers';
    }

    public function getAll(): array
    {

        $response = $this->httpClient->get(
            $this->buildUrl(),
            $this->getHeaders()
        );

        $data = $this->handleResponse($response);

        $producers = [];
        foreach ($data as $item) {
            $producers[] = Producer::fromArray($item);
        }

        return $producers;
    }

    public function create(Producer $producer): Producer
    {
        $response = $this->httpClient->post(
            $this->buildUrl(),
            ['producer' => $producer->toArray()],
            $this->getHeaders()
        );



        $data = $this->handleResponse($response);

        return Producer::fromArray($data);
    }
}
