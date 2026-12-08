<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class SmtpSsl implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'tls',  'label' => __('TLS (STARTTLS, recommended)')],
            ['value' => 'ssl',  'label' => __('SSL')],
            ['value' => '',     'label' => __('None')],
        ];
    }
}
