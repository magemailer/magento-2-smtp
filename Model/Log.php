<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model;

use MageMailer\Smtp\Api\Data\LogInterface;
use MageMailer\Smtp\Model\ResourceModel\Log as LogResource;
use Magento\Framework\Model\AbstractModel;

class Log extends AbstractModel implements LogInterface
{
    protected function _construct(): void
    {
        $this->_init(LogResource::class);
    }

    public function getLogId(): ?int       { return $this->getData(self::LOG_ID) ? (int) $this->getData(self::LOG_ID) : null; }
    public function getMessageId(): ?string { return $this->getData(self::MESSAGE_ID); }
    public function getSubject(): ?string   { return $this->getData(self::SUBJECT); }
    public function getSender(): ?string    { return $this->getData(self::SENDER); }
    public function getRecipient(): string  { return (string) $this->getData(self::RECIPIENT); }
    public function getCc(): ?string        { return $this->getData(self::CC); }
    public function getBcc(): ?string       { return $this->getData(self::BCC); }
    public function getBodyHtml(): ?string  { return $this->getData(self::BODY_HTML); }
    public function getBodyText(): ?string  { return $this->getData(self::BODY_TEXT); }
    public function getHeaders(): ?string   { return $this->getData(self::HEADERS); }
    public function getStatus(): string     { return (string) ($this->getData(self::STATUS) ?? self::STATUS_PENDING); }
    public function getErrorMessage(): ?string { return $this->getData(self::ERROR_MESSAGE); }
    public function getSmtpHost(): ?string  { return $this->getData(self::SMTP_HOST); }
    public function getCreatedAt(): ?string { return $this->getData(self::CREATED_AT); }
    public function getSentAt(): ?string    { return $this->getData(self::SENT_AT); }
    public function getAttachments(): ?string { return $this->getData(self::ATTACHMENTS); }

    public function setLogId(int $id): self           { return $this->setData(self::LOG_ID, $id); }
    public function setMessageId(?string $v): self     { return $this->setData(self::MESSAGE_ID, $v); }
    public function setSubject(?string $v): self       { return $this->setData(self::SUBJECT, $v); }
    public function setSender(?string $v): self        { return $this->setData(self::SENDER, $v); }
    public function setRecipient(string $v): self      { return $this->setData(self::RECIPIENT, $v); }
    public function setCc(?string $v): self            { return $this->setData(self::CC, $v); }
    public function setBcc(?string $v): self           { return $this->setData(self::BCC, $v); }
    public function setBodyHtml(?string $v): self      { return $this->setData(self::BODY_HTML, $v); }
    public function setBodyText(?string $v): self      { return $this->setData(self::BODY_TEXT, $v); }
    public function setHeaders(?string $v): self       { return $this->setData(self::HEADERS, $v); }
    public function setStatus(string $v): self         { return $this->setData(self::STATUS, $v); }
    public function setErrorMessage(?string $v): self  { return $this->setData(self::ERROR_MESSAGE, $v); }
    public function setSmtpHost(?string $v): self      { return $this->setData(self::SMTP_HOST, $v); }
    public function setSentAt(?string $v): self         { return $this->setData(self::SENT_AT, $v); }
    public function setAttachments(?string $v): self    { return $this->setData(self::ATTACHMENTS, $v); }
}
