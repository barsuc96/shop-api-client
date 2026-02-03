<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use ShopApiClient\Client;
use ShopApiClient\Model\Producer;
use ShopApiClient\Exception\ApiException;
use ShopApiClient\Exception\AuthenticationException;
use ShopApiClient\Exception\DuplicateResourceException;

$client = new Client(
    'http://localhost:8091',
    'rest',
    'vKTUeyrt1!',
    null,
    'rekrutacja.localhost'
);


$newProducer = (new Producer())
    ->setId(rand(100, 1000))
    ->setName('Test Producer ' . date('H:i:s'))
    ->setSiteUrl('https://example.com')
    ->setLogoFilename('logo.png')
    ->setOrdering(1)
    ->setSourceId(1);

try {
    $created = $client->producers()->create($newProducer);
    echo "Created: [{$created->getId()}] {$created->getName()}\n";
} catch (DuplicateResourceException $e) {
    echo "Error: Producer already exists\n";
} catch (ApiException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}








echo "=Shop API Client Test=\n";

try {
    $producers = $client->producers()->getAll();
    echo "Found " . count($producers) . " producers:\n";
    foreach ($producers as $producer) {
        echo "  - [{$producer->getId()}] {$producer->getName()}\n";
    }
} catch (ApiException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n";

$newProducer = (new Producer())
    ->setId(9991)
    ->setName('Test Producer ' . date('H:i:s'))
    ->setSiteUrl('https://example.com')
    ->setLogoFilename('logo.png')
    ->setOrdering(1)
    ->setSourceId(1);

try {
    $created = $client->producers()->create($newProducer);
    echo "Created: [{$created->getId()}] {$created->getName()}\n";
} catch (DuplicateResourceException $e) {
    echo "Error: Producer already exists\n";
} catch (ApiException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
