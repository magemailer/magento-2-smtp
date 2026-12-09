<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class LogStatus implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'sent',     'label' => __('Sent')],
            ['value' => 'failed',   'label' => __('Failed')],
            ['value' => 'pending',  'label' => __('Pending')],
            ['value' => 'blocked',  'label' => __('Blocked (Blacklist)')],
            ['value' => 'queued',   'label' => __('Queued (Pending Retry)')],
        ];
    }
}
