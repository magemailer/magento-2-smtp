<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Plugin;

use MageMailer\Smtp\Api\BlacklistRepositoryInterface;
use MageMailer\Smtp\Api\Data\LogInterface;
use MageMailer\Smtp\Api\LogRepositoryInterface;
use MageMailer\Smtp\Api\QueueRepositoryInterface;
use MageMailer\Smtp\Helper\Config;
use MageMailer\Smtp\Model\LogFactory;
use MageMailer\Smtp\Model\QueueFactory;
use MageMailer\Smtp\Model\Transport\Smtp as SmtpTransport;
use Magento\Framework\Mail\EmailMessageInterface;
use Magento\Framework\Mail\TransportInterface;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mime\RawMessage;

class TransportPlugin
{
    public function __construct(
        private readonly Config                       $config,
        private readonly SmtpTransport               $smtpTransport,
        private readonly LogFactory                  $logFactory,
        private readonly LogRepositoryInterface      $logRepository,
        private readonly BlacklistRepositoryInterface $blacklistRepository,
        private readonly QueueFactory                $queueFactory,
        private readonly QueueRepositoryInterface    $queueRepository,
        private readonly StoreManagerInterface       $storeManager,
        private readonly LoggerInterface             $logger
    ) {}

    public function aroundSendMessage(TransportInterface $subject, callable $proceed): void
    {
        if (!$this->config->isEnabled()) {
            $proceed();
            return;
        }

        $message  = $subject->getMessage();
        $storeId  = (int)$this->storeManager->getStore()->getId();
        $log      = null;
        $queued   = false;

        try {
            // BCC archive + Force From (Email-only methods guarded by instanceof)
            $symfonyEmail = $message->getSymfonyMessage();
            if ($symfonyEmail instanceof \Symfony\Component\Mime\Email) {
                $bcc = $this->config->getBccArchive($storeId);
                if ($bcc) {
                    $symfonyEmail->addBcc($bcc);
                }
                $forcedFromEmail = $this->config->getFromEmail($storeId);
                if ($forcedFromEmail) {
                    $forcedFromName = $this->config->getFromName($storeId) ?: '';
                    $symfonyEmail->from(new \Symfony\Component\Mime\Address($forcedFromEmail, $forcedFromName));
                }
            }

            // Blacklist check
            if ($this->isAnyRecipientBlacklisted($message)) {
                if ($this->config->isLogEnabled($storeId)) {
                    $log = $this->buildLog($message, $storeId);
                    $log->setStatus(LogInterface::STATUS_BLOCKED);
                    $this->logRepository->save($log);
                }
                return;
            }

            // Dev mode whitelist
            if ($this->config->isDevModeEnabled($storeId)) {
                $recipients = $this->extractEmails($message->getTo());
                foreach ($recipients as $email) {
                    if (!$this->config->isWhitelisted($email, $storeId)) {
                        $this->logger->info('[MageMailer] Dev mode blocked email to: ' . $email);
                        return;
                    }
                }
            }

            // Build log entry before sending
            if ($this->config->isLogEnabled($storeId)) {
                $log = $this->buildLog($message, $storeId);
            }

            if ($this->config->isEnabled($storeId)) {
                $this->smtpTransport->send($symfonyEmail, $storeId);
            } else {
                $proceed();
            }

            if ($log) {
                $log->setStatus(LogInterface::STATUS_SENT);
                $log->setSentAt(date('Y-m-d H:i:s'));
            }
        } catch (\Exception $e) {
            if ($log) {
                $log->setStatus(LogInterface::STATUS_FAILED);
                $log->setErrorMessage($e->getMessage());
            }

            if ($this->config->isQueueEnabled($storeId) && $message instanceof EmailMessageInterface) {
                $this->enqueue($message, $log, $storeId);
                $queued = true;
                return;
            }

            throw $e;
        } finally {
            if ($log && !$queued) {
                try {
                    $this->logRepository->save($log);
                } catch (\Exception $e) {
                    $this->logger->error('[MageMailer] Failed to save log: ' . $e->getMessage());
                }
            }
        }
    }

    private function buildLog(EmailMessageInterface $message, int $storeId): LogInterface
    {
        /** @var \MageMailer\Smtp\Model\Log $log */
        $log = $this->logFactory->create();

        $from = $message->getFrom();
        $log->setSubject((string)$message->getSubject());
        $log->setSender($from ? $this->formatAddress(reset($from)) : '');
        $log->setRecipient(implode(', ', $this->extractEmails($message->getTo())));
        $log->setCc($message->getCc() ? implode(', ', $this->extractEmails($message->getCc())) : null);
        $log->setBcc($message->getBcc() ? implode(', ', $this->extractEmails($message->getBcc())) : null);

        $symfonyMsg = $message->getSymfonyMessage();
        if ($symfonyMsg instanceof \Symfony\Component\Mime\Email) {
            $log->setBodyHtml($symfonyMsg->getHtmlBody());
            $log->setBodyText($symfonyMsg->getTextBody());
        } else {
            $log->setBodyText($message->getBodyText());
        }
        $log->setSmtpHost($this->config->getSmtpHost($storeId));
        $log->setStatus(LogInterface::STATUS_PENDING);
        $log->setCreatedAt(date('Y-m-d H:i:s'));
        $log->setStoreId($storeId);

        // Extract headers
        $headers = [];
        foreach ($message->getHeaders() as $name => $value) {
            $headers[$name] = is_array($value) ? implode(', ', $value) : (string)$value;
        }
        if ($headers) {
            $log->setHeaders(json_encode($headers));
        }

        // Message-ID from headers
        $log->setMessageId($headers['Message-ID'] ?? $headers['message-id'] ?? null);

        // Attachments from Symfony message
        $log->setAttachments($this->extractAttachments($message));

        return $log;
    }

    private function extractAttachments(EmailMessageInterface $message): ?string
    {
        try {
            $symfonyMsg = $message->getSymfonyMessage();
            if (!$symfonyMsg instanceof \Symfony\Component\Mime\Email) {
                return null;
            }
            $attachments = [];
            foreach ($symfonyMsg->getAttachments() as $part) {
                $disposition = $part->getPreparedHeaders()->get('Content-Disposition');
                if ($disposition) {
                    $filename = $disposition->getParameter('filename') ?? 'attachment';
                    $attachments[] = [
                        'filename' => $filename,
                        'type'     => $part->getMediaType() . '/' . $part->getMediaSubtype(),
                        'size'     => strlen($part->getBody()),
                    ];
                }
            }
            return $attachments ? json_encode($attachments) : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function enqueue(EmailMessageInterface $message, ?LogInterface $log, int $storeId): void
    {
        if ($log) {
            $log->setStatus(LogInterface::STATUS_QUEUED);
            $this->logRepository->save($log);
        }

        $queue = $this->queueFactory->create();
        $queue->setLogId($log ? (int)$log->getLogId() : null);
        $queue->setStoreId($storeId);
        $queue->setSubject((string)$message->getSubject());
        $queue->setRecipient(implode(', ', $this->extractEmails($message->getTo())));
        $queue->setMessageRaw($message->toString());
        $queue->setAttempts(0);
        $queue->setStatus(\MageMailer\Smtp\Api\Data\QueueInterface::STATUS_PENDING);
        $queue->setCreatedAt(date('Y-m-d H:i:s'));
        $queue->setNextRetryAt(date('Y-m-d H:i:s', time() + 300));
        $this->queueRepository->save($queue);
    }

    private function isAnyRecipientBlacklisted(EmailMessageInterface $message): bool
    {
        $allEmails = array_merge(
            $this->extractEmails($message->getTo()),
            $this->extractEmails($message->getCc() ?? []),
            $this->extractEmails($message->getBcc() ?? [])
        );

        foreach ($allEmails as $email) {
            if ($this->blacklistRepository->getByEmail($email) !== null) {
                return true;
            }
        }
        return false;
    }

    private function extractEmails(array $addresses): array
    {
        return array_filter(array_map(
            fn($addr) => $addr instanceof \Magento\Framework\Mail\Address ? $addr->getEmail() : (string)$addr,
            $addresses
        ));
    }

    private function formatAddress(\Magento\Framework\Mail\Address $address): string
    {
        $name  = $address->getName();
        $email = $address->getEmail();
        return $name ? sprintf('%s <%s>', $name, $email) : (string)$email;
    }
}
