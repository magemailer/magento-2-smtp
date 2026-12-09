<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\Config\Source;

use MageMailer\Smtp\Api\Data\QueueInterface;
use Magento\Framework\Data\OptionSourceInterface;

class QueueStatus implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => QueueInterface::STATUS_PENDING,          'label' => __('Pending')],
            ['value' => QueueInterface::STATUS_PROCESSING,       'label' => __('Processing')],
            ['value' => QueueInterface::STATUS_SENT,             'label' => __('Sent')],
            ['value' => QueueInterface::STATUS_FAILED_PERMANENT, 'label' => __('Failed (Permanent)')],
        ];
    }
}
