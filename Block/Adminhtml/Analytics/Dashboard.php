<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Block\Adminhtml\Analytics;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\App\ResourceConnection;

class Dashboard extends Template
{
    protected $_template = 'MageMailer_Smtp::analytics/dashboard.phtml';

    public function __construct(
        Context $context,
        private readonly ResourceConnection $resource,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function getMonthStats(): array
    {
        $conn = $this->resource->getConnection();
        $tbl  = $this->resource->getTableName('magemailer_smtp_log');

        $row = $conn->fetchRow(
            "SELECT
                COUNT(*) AS total,
                SUM(status = 'sent') AS sent,
                SUM(status IN ('failed','failed_permanent')) AS failed,
                SUM(status = 'blocked') AS blocked,
                SUM(status IN ('pending','queued')) AS queued
             FROM {$tbl}
             WHERE created_at >= DATE_FORMAT(NOW(), '%Y-%m-01')"
        );

        return $row ?: ['total' => 0, 'sent' => 0, 'failed' => 0, 'blocked' => 0, 'queued' => 0];
    }

    public function getAllTimeStats(): array
    {
        $conn = $this->resource->getConnection();
        $tbl  = $this->resource->getTableName('magemailer_smtp_log');

        $row = $conn->fetchRow(
            "SELECT
                COUNT(*) AS total,
                SUM(status = 'sent') AS sent,
                SUM(status IN ('failed','failed_permanent')) AS failed,
                SUM(status = 'blocked') AS blocked
             FROM {$tbl}"
        );

        return $row ?: ['total' => 0, 'sent' => 0, 'failed' => 0, 'blocked' => 0];
    }

    public function getDailyStats(int $days = 14): array
    {
        $conn = $this->resource->getConnection();
        $tbl  = $this->resource->getTableName('magemailer_smtp_log');

        $rows = $conn->fetchAll(
            "SELECT
                DATE(created_at) AS day,
                SUM(status = 'sent') AS sent,
                SUM(status IN ('failed','failed_permanent')) AS failed
             FROM {$tbl}
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL {$days} DAY)
             GROUP BY DATE(created_at)
             ORDER BY day ASC"
        );

        // Fill in missing days with zeros
        $result = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $result[date('Y-m-d', strtotime("-{$i} days"))] = ['sent' => 0, 'failed' => 0];
        }
        foreach ($rows as $row) {
            $result[$row['day']] = ['sent' => (int)$row['sent'], 'failed' => (int)$row['failed']];
        }

        return $result;
    }

    public function getQueueStats(): array
    {
        $conn = $this->resource->getConnection();
        $tbl  = $this->resource->getTableName('magemailer_smtp_queue');

        if (!$this->resource->getConnection()->isTableExists($tbl)) {
            return ['pending' => 0, 'failed_permanent' => 0];
        }

        $row = $conn->fetchRow(
            "SELECT
                SUM(status = 'pending') AS pending,
                SUM(status = 'failed_permanent') AS failed_permanent
             FROM {$tbl}"
        );

        return $row ?: ['pending' => 0, 'failed_permanent' => 0];
    }

    public function getRecentFailures(int $limit = 5): array
    {
        $conn = $this->resource->getConnection();
        $tbl  = $this->resource->getTableName('magemailer_smtp_log');

        return $conn->fetchAll(
            "SELECT log_id, subject, recipient, error_message, created_at
             FROM {$tbl}
             WHERE status IN ('failed','failed_permanent')
             ORDER BY created_at DESC
             LIMIT {$limit}"
        );
    }

    public function getDeliveryRate(array $stats): string
    {
        if (empty($stats['total']) || (int)$stats['total'] === 0) {
            return '—';
        }
        return round((int)$stats['sent'] / (int)$stats['total'] * 100, 1) . '%';
    }
}
