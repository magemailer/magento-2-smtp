<?php
declare(strict_types=1);

namespace MageMailer\Smtp\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Oauth2Provider implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'none',      'label' => '-- Disabled (use password) --'],
            ['value' => 'google',    'label' => 'Google / Gmail / Google Workspace'],
            ['value' => 'microsoft', 'label' => 'Microsoft / Office 365 / Outlook'],
        ];
    }
}
