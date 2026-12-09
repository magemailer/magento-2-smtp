<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class SmtpAuth implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'login',  'label' => __('LOGIN')],
            ['value' => 'plain',  'label' => __('PLAIN')],
            ['value' => 'crammd5','label' => __('CRAM-MD5')],
            ['value' => '',       'label' => __('None')],
        ];
    }
}
