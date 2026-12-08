<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Cron;

use MageMailer\Smtp\Helper\Config;
use MageMailer\Smtp\Model\ResourceModel\Log\CollectionFactory;
use Psr\Log\LoggerInterface;

class CleanLogs
{
    public function __construct(
        private readonly Config $config,
        private readonly CollectionFactory $collectionFactory,
        private readonly LoggerInterface $logger
    ) {}

    public function execute(): void
    {
        if (!$this->config->isLogEnabled()) {
            return;
        }

        $days    = $this->config->getLogRetentionDays();
        $cutoff  = date('Y-m-d H:i:s', strtotime("-{$days} days"));

        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('created_at', ['lt' => $cutoff]);

        $deleted = 0;
        foreach ($collection as $log) {
            $log->delete();
            $deleted++;
        }

        if ($deleted > 0) {
            $this->logger->info(sprintf('[MageMailer] Cleaned %d email log record(s) older than %d days.', $deleted, $days));
        }
    }
}
