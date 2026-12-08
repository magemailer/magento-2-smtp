<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Ui\Component\Listing\Column;

use Magento\Ui\Component\Listing\Columns\Column;

class Status extends Column
{
    private const LABELS = [
        'sent'    => '<span style="color:#1a7c2f;font-weight:600">Sent</span>',
        'failed'  => '<span style="color:#b30000;font-weight:600">Failed</span>',
        'pending' => '<span style="color:#996600;font-weight:600">Pending</span>',
    ];

    public function prepareDataSource(array $dataSource): array
    {
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }
        $field = $this->getData('name');
        foreach ($dataSource['data']['items'] as &$item) {
            $status = $item[$field] ?? 'pending';
            $item[$field] = self::LABELS[$status] ?? $status;
        }
        return $dataSource;
    }
}
