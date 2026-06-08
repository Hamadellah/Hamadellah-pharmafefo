<?php

namespace App\Entity;

/**
 * ReturnProduct entity (a supplier return for a batch).
 * (The class is named ReturnProduct because "Return" is a reserved word in PHP.)
 * Only properties + getters + setters.
 */
class ReturnProduct
{
    private ?int $id = null;
    private int $batchId = 0;
    private int $quantity = 0;
    private ?string $reason = null;
    private ?string $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getBatchId(): int
    {
        return $this->batchId;
    }

    public function setBatchId(int $batchId): void
    {
        $this->batchId = $batchId;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function setReason(?string $reason): void
    {
        $this->reason = $reason;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }
}
