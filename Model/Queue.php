<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model;

use MageMailer\Smtp\Api\Data\QueueInterface;
use MageMailer\Smtp\Model\ResourceModel\Queue as QueueResource;
use Magento\Framework\Model\AbstractModel;

class Queue extends AbstractModel implements QueueInterface
{
    protected function _construct(): void
    {
        $this->_init(QueueResource::class);
    }

    public function getQueueId(): ?int
    {
        $v = $this->getData(self::QUEUE_ID);
        return $v !== null ? (int) $v : null;
    }

    public function setQueueId(int $id): self
    {
        return $this->setData(self::QUEUE_ID, $id);
    }

    public function getLogId(): ?int
    {
        $v = $this->getData(self::LOG_ID);
        return $v !== null ? (int) $v : null;
    }

    public function setLogId(?int $logId): self
    {
        return $this->setData(self::LOG_ID, $logId);
    }

    public function getStoreId(): int
    {
        return (int) $this->getData(self::STORE_ID);
    }

    public function setStoreId(int $storeId): self
    {
        return $this->setData(self::STORE_ID, $storeId);
    }

    public function getSubject(): ?string
    {
        return $this->getData(self::SUBJECT);
    }

    public function setSubject(?string $subject): self
    {
        return $this->setData(self::SUBJECT, $subject);
    }

    public function getRecipient(): ?string
    {
        return $this->getData(self::RECIPIENT);
    }

    public function setRecipient(?string $recipient): self
    {
        return $this->setData(self::RECIPIENT, $recipient);
    }

    public function getMessageRaw(): string
    {
        return (string) $this->getData(self::MESSAGE_RAW);
    }

    public function setMessageRaw(string $raw): self
    {
        return $this->setData(self::MESSAGE_RAW, $raw);
    }

    public function getStatus(): string
    {
        return (string) $this->getData(self::STATUS);
    }

    public function setStatus(string $status): self
    {
        return $this->setData(self::STATUS, $status);
    }

    public function getAttempts(): int
    {
        return (int) $this->getData(self::ATTEMPTS);
    }

    public function setAttempts(int $attempts): self
    {
        return $this->setData(self::ATTEMPTS, $attempts);
    }

    public function getMaxAttempts(): int
    {
        return (int) $this->getData(self::MAX_ATTEMPTS);
    }

    public function setMaxAttempts(int $maxAttempts): self
    {
        return $this->setData(self::MAX_ATTEMPTS, $maxAttempts);
    }

    public function getNextRetryAt(): ?string
    {
        return $this->getData(self::NEXT_RETRY_AT);
    }

    public function setNextRetryAt(?string $time): self
    {
        return $this->setData(self::NEXT_RETRY_AT, $time);
    }

    public function getErrorMessage(): ?string
    {
        return $this->getData(self::ERROR_MESSAGE);
    }

    public function setErrorMessage(?string $message): self
    {
        return $this->setData(self::ERROR_MESSAGE, $message);
    }

    public function getCreatedAt(): ?string
    {
        return $this->getData(self::CREATED_AT);
    }

    public function getUpdatedAt(): ?string
    {
        return $this->getData(self::UPDATED_AT);
    }

    public function incrementAttempts(): self
    {
        $attempts = $this->getAttempts() + 1;
        $this->setAttempts($attempts);

        $delays = self::RETRY_DELAYS;
        $delay  = $delays[min($attempts, count($delays) - 1)];
        $this->setNextRetryAt(date('Y-m-d H:i:s', time() + $delay));

        return $this;
    }
}
