<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model;

use MageMailer\Smtp\Api\Data\BlacklistInterface;
use MageMailer\Smtp\Model\ResourceModel\Blacklist as BlacklistResource;
use Magento\Framework\Model\AbstractModel;

class Blacklist extends AbstractModel implements BlacklistInterface
{
    protected function _construct(): void
    {
        $this->_init(BlacklistResource::class);
    }

    public function getBlacklistId(): ?int
    {
        $v = $this->getData(self::BLACKLIST_ID);
        return $v !== null ? (int) $v : null;
    }

    public function setBlacklistId(int $id): self
    {
        return $this->setData(self::BLACKLIST_ID, $id);
    }

    public function getEmail(): string
    {
        return (string) $this->getData(self::EMAIL);
    }

    public function setEmail(string $email): self
    {
        return $this->setData(self::EMAIL, strtolower(trim($email)));
    }

    public function getReason(): string
    {
        return (string) $this->getData(self::REASON);
    }

    public function setReason(string $reason): self
    {
        return $this->setData(self::REASON, $reason);
    }

    public function getAutoAdded(): bool
    {
        return (bool) $this->getData(self::AUTO_ADDED);
    }

    public function setAutoAdded(bool $autoAdded): self
    {
        return $this->setData(self::AUTO_ADDED, (int) $autoAdded);
    }

    public function getCreatedAt(): ?string
    {
        return $this->getData(self::CREATED_AT);
    }

    public function setCreatedAt(string $createdAt): self
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }
}
