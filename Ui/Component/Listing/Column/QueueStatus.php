<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Ui\Component\Listing\Column;

use MageMailer\Smtp\Api\Data\QueueInterface;
use Magento\Ui\Component\Listing\Columns\Column;

class QueueStatus extends Column
{
    private const BADGES = [
        QueueInterface::STATUS_PENDING          => 'background:#e3f2fd;color:#1565c0',
        QueueInterface::STATUS_PROCESSING       => 'background:#fff8e1;color:#f57f17',
        QueueInterface::STATUS_SENT             => 'background:#e8f5e9;color:#2e7d32',
        QueueInterface::STATUS_FAILED_PERMANENT => 'background:#ffebee;color:#c62828',
    ];

    public function prepareDataSource(array $dataSource): array
    {
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }

        foreach ($dataSource['data']['items'] as &$item) {
            $status = $item[$this->getData('name')] ?? '';
            $style  = self::BADGES[$status] ?? 'background:#f5f5f5;color:#666';
            $label  = ucfirst(str_replace('_', ' ', $status));
            $item[$this->getData('name')] =
                "<span style=\"{$style};padding:2px 8px;border-radius:12px;font-size:11px;font-weight:600;\">"
                . htmlspecialchars($label) . '</span>';
        }

        return $dataSource;
    }
}
