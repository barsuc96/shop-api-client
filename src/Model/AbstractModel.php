<?php

declare(strict_types=1);

namespace ShopApiClient\Model;

abstract class AbstractModel
{
    abstract public static function fromArray(array $data): self;

    abstract public function toArray(): array;
}
