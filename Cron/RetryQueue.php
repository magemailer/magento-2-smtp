<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Cron;

use MageMailer\Smtp\Api\Data\LogInterface;
use MageMailer\Smtp\Api\Data\QueueInterface;
use MageMailer\Smtp\Api\LogRepositoryInterface;
use MageMailer\Smtp\Api\QueueRepositoryInterface;
use MageMailer\Smtp\Helper\Config;
use MageMailer\Smtp\Model\ResourceModel\Queue\Collection as QueueCollection;
use MageMailer\Smtp\Model\ResourceModel\Queue\CollectionFactory as QueueCollectionFactory;
use MageMailer\Smtp\Model\Transport\Smtp as SmtpTransport;
use Magento\Framework\Exception\NoSuchEntityException;
use Symfony\Component\Mime\RawMessage;
use Psr\Log\LoggerInterface;

class RetryQueue
{
    public function __construct(
        private readonly Config                   $config,
        private readonly QueueRepositoryInterface $queueRepository,
        private readonly QueueCollectionFactory   $queueCollectionFactory,
        private readonly LogRepositoryInterface   $logRepository,
        private readonly SmtpTransport            $smtpTransport,
        private readonly LoggerInterface          $logger
    ) {}

    public function execute(): void
    {
        if (!$this->config->isQueueEnabled()) {
            return;
        }

        /** @var QueueCollection $collection */
        $collection = $this->queueCollectionFactory->create();
        $collection->addFieldToFilter('status', QueueInterface::STATUS_PENDING)
                   ->addFieldToFilter('next_retry_at', ['lteq' => date('Y-m-d H:i:s')])
                   ->setPageSize(50); // process up to 50 per cron run

        foreach ($collection as $item) {
            $this->processItem($item);
        }
    }

    private function processItem(QueueInterface $item): void
    {
        // Mark as processing to prevent duplicate runs
        $item->setStatus(QueueInterface::STATUS_PROCESSING);
        try {
            $this->queueRepository->save($item);
        } catch (\Exception $e) {
            return; // Another process grabbed it
        }

        try {
            $message = new RawMessage($item->getMessageRaw());
            $this->smtpTransport->send($message, $item->getStoreId() ?: null);

            $item->setStatus(QueueInterface::STATUS_SENT)
                 ->setErrorMessage(null);

            $this->updateLogStatus($item, LogInterface::STATUS_SENT, null);
            $this->logger->info(sprintf(
                '[MageMailer] Queue: successfully sent queued email (queue_id=%d, attempt=%d).',
                $item->getQueueId(),
                $item->getAttempts() + 1
            ));
        } catch (\Exception $e) {
            $item->incrementAttempts();
            $item->setErrorMessage($e->getMessage());

            if ($item->getAttempts() >= $item->getMaxAttempts()) {
                $item->setStatus(QueueInterface::STATUS_FAILED_PERMANENT);
                $this->updateLogStatus($item, LogInterface::STATUS_FAILED,
                    sprintf('[QUEUE] Max retries (%d) reached. Last error: %s', $item->getMaxAttempts(), $e->getMessage())
                );
                $this->logger->error(sprintf(
                    '[MageMailer] Queue: permanently failed queue_id=%d after %d attempts: %s',
                    $item->getQueueId(), $item->getAttempts(), $e->getMessage()
                ));
            } else {
                $item->setStatus(QueueInterface::STATUS_PENDING);
                $this->logger->warning(sprintf(
                    '[MageMailer] Queue: retry %d/%d failed for queue_id=%d, next retry at %s. Error: %s',
                    $item->getAttempts(), $item->getMaxAttempts(),
                    $item->getQueueId(), $item->getNextRetryAt(), $e->getMessage()
                ));
            }
        }

        try {
            $this->queueRepository->save($item);
        } catch (\Exception $e) {
            $this->logger->error('[MageMailer] Queue: could not update queue entry: ' . $e->getMessage());
        }
    }

    private function updateLogStatus(QueueInterface $item, string $status, ?string $errorMessage): void
    {
        $logId = $item->getLogId();
        if (!$logId) {
            return;
        }
        try {
            $log = $this->logRepository->getById($logId);
            $log->setStatus($status);
            if ($status === LogInterface::STATUS_SENT) {
                $log->setSentAt(date('Y-m-d H:i:s'));
                $log->setErrorMessage(null);
            } else {
                $log->setErrorMessage($errorMessage);
            }
            $this->logRepository->save($log);
        } catch (NoSuchEntityException) {
            // Log was deleted — not an error
        } catch (\Exception $e) {
            $this->logger->error('[MageMailer] Queue: could not update log entry: ' . $e->getMessage());
        }
    }
}
