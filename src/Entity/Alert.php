<?php

namespace App\Entity;

/**
 * Alert entity (an expiry warning linked to a batch).
 * level is one of: GREEN, ORANGE, RED, EXPIRED.
 * Only properties + getters + setters.
 */
class Alert
{
    private ?int $id = null;
    private int $batchId = 0;
    private string $level = 'GREEN';
    private ?string $message = null;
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

    public function getLevel(): string
    {
        return $this->level;
    }

    public function setLevel(string $level): void
    {
        $this->level = $level;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): void
    {
        $this->message = $message;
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
