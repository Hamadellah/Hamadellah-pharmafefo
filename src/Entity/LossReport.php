<?php

namespace App\Entity;

/**
 * LossReport entity (destroyed / lost stock for a batch).
 * Used to compute monthly losses on the dashboard.
 * Only properties + getters + setters.
 */
class LossReport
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
