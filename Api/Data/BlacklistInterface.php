<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Api\Data;

interface BlacklistInterface
{
    public const BLACKLIST_ID  = 'blacklist_id';
    public const EMAIL         = 'email';
    public const REASON        = 'reason';
    public const AUTO_ADDED    = 'auto_added';
    public const CREATED_AT    = 'created_at';

    public function getBlacklistId(): ?int;
    public function setBlacklistId(int $id): self;

    public function getEmail(): string;
    public function setEmail(string $email): self;

    public function getReason(): string;
    public function setReason(string $reason): self;

    public function getAutoAdded(): bool;
    public function setAutoAdded(bool $autoAdded): self;

    public function getCreatedAt(): ?string;
    public function setCreatedAt(string $createdAt): self;
}
