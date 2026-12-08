<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Api\Data;

interface LogInterface
{
    public const LOG_ID       = 'log_id';
    public const MESSAGE_ID   = 'message_id';
    public const SUBJECT      = 'subject';
    public const SENDER       = 'sender';
    public const RECIPIENT    = 'recipient';
    public const CC           = 'cc';
    public const BCC          = 'bcc';
    public const BODY_HTML    = 'body_html';
    public const BODY_TEXT    = 'body_text';
    public const HEADERS      = 'headers';
    public const STATUS       = 'status';
    public const ERROR_MESSAGE = 'error_message';
    public const SMTP_HOST    = 'smtp_host';
    public const CREATED_AT   = 'created_at';
    public const SENT_AT      = 'sent_at';

    public const ATTACHMENTS   = 'attachments';

    public const STATUS_PENDING  = 'pending';
    public const STATUS_SENT     = 'sent';
    public const STATUS_FAILED   = 'failed';
    public const STATUS_BLOCKED  = 'blocked';
    public const STATUS_QUEUED   = 'queued';

    public function getLogId(): ?int;
    public function getMessageId(): ?string;
    public function getSubject(): ?string;
    public function getSender(): ?string;
    public function getRecipient(): string;
    public function getCc(): ?string;
    public function getBcc(): ?string;
    public function getBodyHtml(): ?string;
    public function getBodyText(): ?string;
    public function getHeaders(): ?string;
    public function getStatus(): string;
    public function getErrorMessage(): ?string;
    public function getSmtpHost(): ?string;
    public function getCreatedAt(): ?string;
    public function getSentAt(): ?string;

    public function setLogId(int $id): self;
    public function setMessageId(?string $messageId): self;
    public function setSubject(?string $subject): self;
    public function setSender(?string $sender): self;
    public function setRecipient(string $recipient): self;
    public function setCc(?string $cc): self;
    public function setBcc(?string $bcc): self;
    public function setBodyHtml(?string $html): self;
    public function setBodyText(?string $text): self;
    public function setHeaders(?string $headers): self;
    public function setStatus(string $status): self;
    public function setErrorMessage(?string $error): self;
    public function setSmtpHost(?string $host): self;
    public function setSentAt(?string $sentAt): self;

    public function getAttachments(): ?string;
    public function setAttachments(?string $attachments): self;
}
