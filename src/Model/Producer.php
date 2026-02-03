<?php

declare(strict_types=1);

namespace ShopApiClient\Model;

class Producer extends AbstractModel
{
    private ?int $id = null;
    private ?string $name = null;
    private ?string $siteUrl = null;
    private ?string $logoFilename = null;
    private ?int $ordering = null;
    private ?int $sourceId = null;

    public static function fromArray(array $data): self
    {
        $producer = new Producer();

        if (isset($data['id'])) {
            $producer->setId((int) $data['id']);
        }
        if (isset($data['name'])) {
            $producer->setName($data['name']);
        }
        if (isset($data['site_url'])) {
            $producer->setSiteUrl($data['site_url']);
        }
        if (isset($data['logo_filename'])) {
            $producer->setLogoFilename($data['logo_filename']);
        }
        if (isset($data['ordering'])) {
            $producer->setOrdering((int) $data['ordering']);
        }
        if (isset($data['source_id'])) {
            $producer->setSourceId((int) $data['source_id']);
        }


        return $producer;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'site_url' => $this->siteUrl,
            'logo_filename' => $this->logoFilename,
            'ordering' => $this->ordering,
            'source_id' => $this->sourceId,
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getSiteUrl(): ?string
    {
        return $this->siteUrl;
    }

    public function getLogoFilename(): ?string
    {
        return $this->logoFilename;
    }

    public function getOrdering(): ?int
    {
        return $this->ordering;
    }

    public function getSourceId(): ?int
    {
        return $this->sourceId;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function setSiteUrl(string $siteUrl): self
    {
        $this->siteUrl = $siteUrl;
        return $this;
    }

    public function setLogoFilename(string $logoFilename): self
    {
        $this->logoFilename = $logoFilename;
        return $this;
    }

    public function setOrdering(int $ordering): self
    {
        $this->ordering = $ordering;
        return $this;
    }

    public function setSourceId(int $sourceId): self
    {
        $this->sourceId = $sourceId;
        return $this;
    }
}
