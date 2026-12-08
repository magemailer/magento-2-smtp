<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Api\Data;

interface QueueInterface
{
    public const QUEUE_ID       = 'queue_id';
    public const LOG_ID         = 'log_id';
    public const STORE_ID       = 'store_id';
    public const SUBJECT        = 'subject';
    public const RECIPIENT      = 'recipient';
    public const MESSAGE_RAW    = 'message_raw';
    public const STATUS         = 'status';
    public const ATTEMPTS       = 'attempts';
    public const MAX_ATTEMPTS   = 'max_attempts';
    public const NEXT_RETRY_AT  = 'next_retry_at';
    public const ERROR_MESSAGE  = 'error_message';
    public const CREATED_AT     = 'created_at';
    public const UPDATED_AT     = 'updated_at';

    public const STATUS_PENDING          = 'pending';
    public const STATUS_PROCESSING       = 'processing';
    public const STATUS_SENT             = 'sent';
    public const STATUS_FAILED_PERMANENT = 'failed_permanent';

    /** Retry delay in seconds per attempt index: 5m, 30m, 2h, 24h, 24h */
    public const RETRY_DELAYS = [300, 1800, 7200, 86400, 86400];

    public function getQueueId(): ?int;
    public function setQueueId(int $id): self;

    public function getLogId(): ?int;
    public function setLogId(?int $logId): self;

    public function getStoreId(): int;
    public function setStoreId(int $storeId): self;

    public function getSubject(): ?string;
    public function setSubject(?string $subject): self;

    public function getRecipient(): ?string;
    public function setRecipient(?string $recipient): self;

    public function getMessageRaw(): string;
    public function setMessageRaw(string $raw): self;

    public function getStatus(): string;
    public function setStatus(string $status): self;

    public function getAttempts(): int;
    public function setAttempts(int $attempts): self;

    public function getMaxAttempts(): int;
    public function setMaxAttempts(int $maxAttempts): self;

    public function getNextRetryAt(): ?string;
    public function setNextRetryAt(?string $time): self;

    public function getErrorMessage(): ?string;
    public function setErrorMessage(?string $message): self;

    public function getCreatedAt(): ?string;
    public function getUpdatedAt(): ?string;
}
